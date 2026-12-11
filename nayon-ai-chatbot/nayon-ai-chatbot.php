<?php
/*
Plugin Name: Nayon AI Chatbot (OpenAI Integrated)
Description: Context-aware OpenAI Chat Completions chatbot for WordPress (Project 7 - CO2/CO3). Registers REST endpoint, admin settings, [nayon_ai_chatbot] shortcode, and floating widget.
Version: 1.0.0
Author: Imtiaj Uddin Nayon
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nac_default_options() {
	return array(
		'api_key'       => '',
		'model'         => 'gpt-4o-mini',
		'bot_name'      => 'PulseAI Assistant',
		'welcome_msg'   => 'Hi! Ask me about features, pricing, or DIU MCT Web Engineering projects.',
		'system_prompt' => 'You are a helpful, concise, context-aware website assistant for this WordPress site. Answer visitor questions clearly and guide them toward relevant sections or CTAs.',
		'accent_color'  => '#6366f1',
		'auto_float'    => 1,
	);
}

function nac_get_options() {
	$saved = get_option( 'nac_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), nac_default_options() );
}

function nac_enqueue_assets() {
	$opts = nac_get_options();
	wp_enqueue_style( 'nac-chatbot-css', plugin_dir_url( __FILE__ ) . 'assets/css/chatbot.css', array(), '1.0.0' );
	wp_enqueue_script( 'nac-chatbot-js', plugin_dir_url( __FILE__ ) . 'assets/js/chatbot.js', array(), '1.0.0', true );
	wp_localize_script( 'nac-chatbot-js', 'NayonChatbotConfig', array(
		'endpoint'   => esc_url_raw( rest_url( 'nayon-ai/v1/chat' ) ),
		'nonce'      => wp_create_nonce( 'wp_rest' ),
		'botName'    => $opts['bot_name'],
		'welcomeMsg' => $opts['welcome_msg'],
		'accent'     => $opts['accent_color'],
		'siteTitle'  => get_bloginfo( 'name' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'nac_enqueue_assets' );

function nac_register_rest_routes() {
	register_rest_route( 'nayon-ai/v1', '/chat', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'nac_handle_chat_request',
	) );
}
add_action( 'rest_api_init', 'nac_register_rest_routes' );

function nac_local_context_fallback( $message, $site_title ) {
	$q = strtolower( $message );
	if ( strpos( $q, 'price' ) !== false || strpos( $q, 'plan' ) !== false || strpos( $q, 'cost' ) !== false ) {
		return "For {$site_title}, Starter is free for students, Pro Studio is \$19/month with custom workflows, and Team Scale is \$49/month.";
	}
	if ( strpos( $q, 'feature' ) !== false || strpos( $q, 'work' ) !== false || strpos( $q, 'what' ) !== false ) {
		return "{$site_title} provides modular sections, fast WordPress integration, analytics tracking, and live AI visitor assistance.";
	}
	if ( strpos( $q, 'contact' ) !== false || strpos( $q, 'demo' ) !== false || strpos( $q, 'start' ) !== false ) {
		return "You can start immediately by clicking the primary Get Started CTA button or filling out the quick launch form on this page.";
	}
	if ( strpos( $q, 'mct' ) !== false || strpos( $q, 'nayon' ) !== false || strpos( $q, 'diu' ) !== false ) {
		return "This WordPress AI Chatbot plugin was developed by Imtiaj Uddin Nayon (DIU MCT, Batch 37) using WordPress REST API + OpenAI Chat Completions.";
	}
	return "Thanks for asking about \"{$message}\"! I'm {$site_title}'s context-aware assistant. Enter an OpenAI API key in Settings -> Nayon AI Chatbot for live GPT responses, or ask me about features, pricing, or getting started.";
}

function nac_handle_chat_request( WP_REST_Request $request ) {
	$params  = $request->get_json_params();
	$message = isset( $params['message'] ) ? sanitize_textarea_field( $params['message'] ) : '';
	$history = isset( $params['history'] ) && is_array( $params['history'] ) ? $params['history'] : array();
	$page    = isset( $params['pageContext'] ) ? sanitize_text_field( $params['pageContext'] ) : '';

	if ( empty( $message ) ) {
		return new WP_REST_Response( array( 'reply' => 'Please type a message first.' ), 400 );
	}

	$opts       = nac_get_options();
	$site_title = get_bloginfo( 'name' );

	if ( empty( $opts['api_key'] ) ) {
		return new WP_REST_Response( array(
			'reply' => nac_local_context_fallback( $message, $site_title ),
			'mode'  => 'context-fallback',
		), 200 );
	}

	$messages = array(
		array(
			'role'    => 'system',
			'content' => $opts['system_prompt'] . ' Website: ' . $site_title . '. Current page context: ' . $page,
		),
	);

	foreach ( array_slice( $history, -6 ) as $turn ) {
		if ( isset( $turn['role'], $turn['content'] ) && in_array( $turn['role'], array( 'user', 'assistant' ), true ) ) {
			$messages[] = array(
				'role'    => $turn['role'],
				'content' => sanitize_textarea_field( $turn['content'] ),
			);
		}
	}
	$messages[] = array( 'role' => 'user', 'content' => $message );

	$response = wp_remote_post( 'https://api.openai.com/v1/chat/completions', array(
		'timeout' => 25,
		'headers' => array(
			'Authorization' => 'Bearer ' . $opts['api_key'],
			'Content-Type'  => 'application/json',
		),
		'body'    => wp_json_encode( array(
			'model'       => $opts['model'],
			'messages'    => $messages,
			'temperature' => 0.6,
			'max_tokens'  => 350,
		) ),
	) );

	if ( is_wp_error( $response ) ) {
		return new WP_REST_Response( array(
			'reply' => nac_local_context_fallback( $message, $site_title ),
			'mode'  => 'fallback-error',
		), 200 );
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( isset( $body['choices'][0]['message']['content'] ) ) {
		return new WP_REST_Response( array(
			'reply' => trim( $body['choices'][0]['message']['content'] ),
			'mode'  => 'openai-live',
		), 200 );
	}

	return new WP_REST_Response( array(
		'reply' => nac_local_context_fallback( $message, $site_title ),
		'mode'  => 'fallback-api',
	), 200 );
}

function nac_render_widget_html( $inline = false ) {
	$opts = nac_get_options();
	ob_start();
	?>
	<div class="nac-chatbot <?php echo $inline ? 'nac-inline' : 'nac-floating'; ?>" data-nayon-chatbot style="--nac-accent: <?php echo esc_attr( $opts['accent_color'] ); ?>;">
		<?php if ( ! $inline ) : ?>
			<button type="button" class="nac-launcher" aria-label="Open AI Chatbot">💬 <span>AI Help</span></button>
		<?php endif; ?>
		<div class="nac-window <?php echo $inline ? 'open' : ''; ?>" role="dialog" aria-label="AI Assistant">
			<div class="nac-head">
				<div>
					<strong><?php echo esc_html( $opts['bot_name'] ); ?></strong>
					<small>Context-Aware OpenAI Assistant</small>
				</div>
				<?php if ( ! $inline ) : ?>
					<button type="button" class="nac-close" aria-label="Close chat">&times;</button>
				<?php endif; ?>
			</div>
			<div class="nac-messages">
				<div class="nac-msg bot"><?php echo esc_html( $opts['welcome_msg'] ); ?></div>
			</div>
			<div class="nac-chips">
				<button type="button" class="nac-chip" data-q="What features are included?">Features</button>
				<button type="button" class="nac-chip" data-q="Tell me about pricing plans">Pricing</button>
				<button type="button" class="nac-chip" data-q="How do I get started?">Get Started</button>
			</div>
			<form class="nac-form">
				<input type="text" class="nac-input" placeholder="Ask anything..." required />
				<button type="submit" class="nac-send">Send</button>
			</form>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function nac_shortcode() {
	return nac_render_widget_html( true );
}
add_shortcode( 'nayon_ai_chatbot', 'nac_shortcode' );

function nac_footer_inject() {
	$opts = nac_get_options();
	if ( ! empty( $opts['auto_float'] ) ) {
		echo nac_render_widget_html( false );
	}
}
add_action( 'wp_footer', 'nac_footer_inject' );

function nac_admin_menu() {
	add_options_page( 'Nayon AI Chatbot', 'Nayon AI Chatbot', 'manage_options', 'nayon-ai-chatbot', 'nac_settings_page' );
}
add_action( 'admin_menu', 'nac_admin_menu' );

function nac_settings_page() {
	if ( isset( $_POST['nac_save'] ) && check_admin_referer( 'nac_save_nonce' ) ) {
		$new = array(
			'api_key'       => sanitize_text_field( $_POST['api_key'] ?? '' ),
			'model'         => sanitize_text_field( $_POST['model'] ?? 'gpt-4o-mini' ),
			'bot_name'      => sanitize_text_field( $_POST['bot_name'] ?? 'PulseAI Assistant' ),
			'welcome_msg'   => sanitize_text_field( $_POST['welcome_msg'] ?? '' ),
			'system_prompt' => sanitize_textarea_field( $_POST['system_prompt'] ?? '' ),
			'accent_color'  => sanitize_hex_color( $_POST['accent_color'] ?? '#6366f1' ),
			'auto_float'    => isset( $_POST['auto_float'] ) ? 1 : 0,
		);
		update_option( 'nac_settings', $new );
		echo '<div class="updated"><p>Nayon AI Chatbot settings saved.</p></div>';
	}
	$opts = nac_get_options();
	?>
	<div class="wrap">
		<h1>Nayon AI Chatbot — OpenAI Configuration</h1>
		<form method="post">
			<?php wp_nonce_field( 'nac_save_nonce' ); ?>
			<table class="form-table">
				<tr><th>OpenAI API Key</th><td><input type="password" name="api_key" value="<?php echo esc_attr( $opts['api_key'] ); ?>" class="regular-text" placeholder="sk-..." /></td></tr>
				<tr><th>OpenAI Model</th><td><select name="model"><option value="gpt-4o-mini" <?php selected( $opts['model'], 'gpt-4o-mini' ); ?>>gpt-4o-mini</option><option value="gpt-4o" <?php selected( $opts['model'], 'gpt-4o' ); ?>>gpt-4o</option></select></td></tr>
				<tr><th>Bot Name</th><td><input type="text" name="bot_name" value="<?php echo esc_attr( $opts['bot_name'] ); ?>" class="regular-text" /></td></tr>
				<tr><th>Welcome Message</th><td><input type="text" name="welcome_msg" value="<?php echo esc_attr( $opts['welcome_msg'] ); ?>" class="large-text" /></td></tr>
				<tr><th>System Context Prompt</th><td><textarea name="system_prompt" rows="4" class="large-text"><?php echo esc_textarea( $opts['system_prompt'] ); ?></textarea></td></tr>
				<tr><th>Accent Color</th><td><input type="color" name="accent_color" value="<?php echo esc_attr( $opts['accent_color'] ); ?>" /></td></tr>
				<tr><th>Auto-Enable Floating Widget</th><td><label><input type="checkbox" name="auto_float" value="1" <?php checked( $opts['auto_float'], 1 ); ?> /> Show floating chatbot across all pages (including Landing Pages)</label></td></tr>
			</table>
			<p><input type="submit" name="nac_save" class="button button-primary" value="Save Settings" /></p>
		</form>
	</div>
	<?php
}
