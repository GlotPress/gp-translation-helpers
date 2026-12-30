<?php

class GP_Test_OpenAI_Review_Settings extends GP_UnitTestCase {

	private function get_localized_settings() {
		$set = $this->factory->translation_set->create_with_project_and_locale();

		// The script may already be registered, with the settings of another test.
		wp_deregister_script( 'gp-comment-feedback-js' );
		( new GP_Translation_Helpers() )->register_comment_feedback_js(
			'translations',
			array(
				'project'         => $set->project,
				'locale_slug'     => $set->locale,
				'translation_set' => $set,
			)
		);

		$data = wp_scripts()->get_data( 'gp-comment-feedback-js', 'data' );
		$this->assertSame( 1, preg_match( '/^var \$gp_comment_feedback_settings = (.*);$/m', $data, $matches ) );
		return json_decode( $matches[1], true );
	}

	function test_the_review_has_a_default_model() {
		$settings = $this->get_localized_settings();

		$this->assertNotEmpty( $settings['openai_model'] );
	}

	function test_the_review_model_can_be_filtered() {
		add_filter(
			'gp_get_openai_model',
			function () {
				return 'a-chosen-model';
			}
		);

		$settings = $this->get_localized_settings();

		$this->assertSame( 'a-chosen-model', $settings['openai_model'] );
	}
}
