<?php
/**
 * Gravity Forms to FluentCRM Connector add-on class.
 *
 * Built on the Gravity Forms Add-On Framework (GFFeedAddOn) so each form can
 * have one or more FluentCRM feeds with field mapping and conditional logic.
 *
 * @package gravity-forms-to-fluentcrm
 */

defined( 'ABSPATH' ) || exit;

GFForms::include_feed_addon_framework();

class GF_FluentCRM_Connector extends GFFeedAddOn {

	protected $_version                  = GF_FLUENTCRM_CONNECTOR_VERSION;
	protected $_min_gravityforms_version = GF_FLUENTCRM_CONNECTOR_MIN_GF_VERSION;
	protected $_slug                     = 'gravity-forms-to-fluentcrm';
	protected $_path                     = 'gravity-forms-to-fluentcrm/gravity-forms-to-fluentcrm.php';
	protected $_full_path                = __FILE__;
	protected $_url                      = 'https://onedog.solutions/';
	protected $_title                    = 'Gravity Forms to FluentCRM Connector';
	protected $_short_title              = 'FluentCRM';

	/**
	 * @var GF_FluentCRM_Connector|null
	 */
	private static $_instance = null;

	/**
	 * @return GF_FluentCRM_Connector
	 */
	public static function get_instance() {
		if ( null === self::$_instance ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	/**
	 * Icon shown in the Gravity Forms settings menu (GF 2.5+).
	 *
	 * @return string
	 */
	public function get_menu_icon() {
		return 'dashicons-businessperson';
	}

	// -------------------------------------------------------------------------
	// Feed settings
	// -------------------------------------------------------------------------

	/**
	 * Only allow feeds to be created when FluentCRM is active.
	 *
	 * @return bool
	 */
	public function can_create_feed() {
		return $this->is_fluentcrm_active();
	}

	/**
	 * Message shown on the feed screen when FluentCRM is not available.
	 *
	 * @return string
	 */
	public function configure_addon_message() {
		if ( ! $this->is_fluentcrm_active() ) {
			return esc_html__( 'FluentCRM must be installed and active before you can configure a FluentCRM feed.', 'gravity-forms-to-fluentcrm' );
		}

		return parent::configure_addon_message();
	}

	/**
	 * Feed settings fields: name, standard field map, custom field map,
	 * tags, lists, opt-in status and conditional logic.
	 *
	 * @return array
	 */
	public function feed_settings_fields() {
		return array(
			array(
				'title'  => esc_html__( 'FluentCRM Feed Settings', 'gravity-forms-to-fluentcrm' ),
				'fields' => array(
					array(
						'name'     => 'feedName',
						'label'    => esc_html__( 'Feed Name', 'gravity-forms-to-fluentcrm' ),
						'type'     => 'text',
						'required' => true,
						'class'    => 'medium',
						'tooltip'  => esc_html__( 'Enter a name to uniquely identify this feed.', 'gravity-forms-to-fluentcrm' ),
					),
				),
			),
			array(
				'title'  => esc_html__( 'Contact Fields', 'gravity-forms-to-fluentcrm' ),
				'fields' => array(
					array(
						'name'      => 'contactFields',
						'label'     => esc_html__( 'Map Fields', 'gravity-forms-to-fluentcrm' ),
						'type'      => 'field_map',
						'field_map' => $this->standard_fields_map(),
						'tooltip'   => esc_html__( 'Associate the FluentCRM contact fields with your Gravity Forms fields. Email is required.', 'gravity-forms-to-fluentcrm' ),
					),
					array(
						'name'                => 'customFields',
						'label'               => esc_html__( 'Custom Fields', 'gravity-forms-to-fluentcrm' ),
						'type'                => 'dynamic_field_map',
						'enable_custom_key'   => false,
						'key_field_title'     => esc_html__( 'FluentCRM Custom Field', 'gravity-forms-to-fluentcrm' ),
						'value_field_title'   => esc_html__( 'Form Field', 'gravity-forms-to-fluentcrm' ),
						'field_map'           => $this->custom_fields_choices(),
						'tooltip'             => esc_html__( 'Map FluentCRM custom contact fields to your Gravity Forms fields. Custom fields are created in FluentCRM under Settings → Contact Custom Fields.', 'gravity-forms-to-fluentcrm' ),
					),
				),
			),
			array(
				'title'  => esc_html__( 'Tags & Lists', 'gravity-forms-to-fluentcrm' ),
				'fields' => array(
					array(
						'name'    => 'contactTags',
						'label'   => esc_html__( 'Apply Tags', 'gravity-forms-to-fluentcrm' ),
						'type'    => 'checkbox',
						'choices' => $this->tag_choices(),
						'tooltip' => esc_html__( 'Select the existing FluentCRM tags to apply to the contact.', 'gravity-forms-to-fluentcrm' ),
					),
					array(
						'name'    => 'contactLists',
						'label'   => esc_html__( 'Add to Lists', 'gravity-forms-to-fluentcrm' ),
						'type'    => 'checkbox',
						'choices' => $this->list_choices(),
						'tooltip' => esc_html__( 'Select the existing FluentCRM lists to add the contact to.', 'gravity-forms-to-fluentcrm' ),
					),
				),
			),
			array(
				'title'  => esc_html__( 'Options', 'gravity-forms-to-fluentcrm' ),
				'fields' => array(
					array(
						'name'          => 'contactStatus',
						'label'         => esc_html__( 'Contact Status', 'gravity-forms-to-fluentcrm' ),
						'type'          => 'select',
						'default_value' => 'subscribed',
						'choices'       => array(
							array(
								'label' => esc_html__( 'Subscribed', 'gravity-forms-to-fluentcrm' ),
								'value' => 'subscribed',
							),
							array(
								'label' => esc_html__( 'Pending (send double opt-in email)', 'gravity-forms-to-fluentcrm' ),
								'value' => 'pending',
							),
						),
						'tooltip'       => esc_html__( 'Choose Pending to require the contact to confirm via a double opt-in email. Contacts who are already subscribed will not be downgraded.', 'gravity-forms-to-fluentcrm' ),
					),
					array(
						'name'    => 'feedCondition',
						'label'   => esc_html__( 'Conditional Logic', 'gravity-forms-to-fluentcrm' ),
						'type'    => 'feed_condition',
						'tooltip' => esc_html__( 'When enabled, the contact will only be sent to FluentCRM when the condition is met.', 'gravity-forms-to-fluentcrm' ),
					),
				),
			),
		);
	}

	/**
	 * Columns displayed on the feed list page.
	 *
	 * @return array
	 */
	public function feed_list_columns() {
		return array(
			'feedName' => esc_html__( 'Name', 'gravity-forms-to-fluentcrm' ),
		);
	}

	/**
	 * Standard FluentCRM contact fields available for mapping.
	 *
	 * @return array
	 */
	private function standard_fields_map() {
		return array(
			array(
				'name'       => 'email',
				'label'      => esc_html__( 'Email Address', 'gravity-forms-to-fluentcrm' ),
				'required'   => true,
				'field_type' => array( 'email', 'hidden' ),
			),
			array(
				'name'  => 'prefix',
				'label' => esc_html__( 'Name Prefix / Title', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'first_name',
				'label' => esc_html__( 'First Name', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'last_name',
				'label' => esc_html__( 'Last Name', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'phone',
				'label' => esc_html__( 'Phone', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'address_line_1',
				'label' => esc_html__( 'Address Line 1', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'address_line_2',
				'label' => esc_html__( 'Address Line 2', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'city',
				'label' => esc_html__( 'City', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'state',
				'label' => esc_html__( 'State', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'postal_code',
				'label' => esc_html__( 'Postal Code', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'country',
				'label' => esc_html__( 'Country', 'gravity-forms-to-fluentcrm' ),
			),
			array(
				'name'  => 'date_of_birth',
				'label' => esc_html__( 'Date of Birth', 'gravity-forms-to-fluentcrm' ),
			),
		);
	}

	/**
	 * FluentCRM custom contact fields, formatted for a dynamic field map.
	 *
	 * @return array
	 */
	private function custom_fields_choices() {
		$choices = array();

		if ( ! function_exists( 'fluentcrm_get_custom_contact_fields' ) ) {
			return $choices;
		}

		$custom_fields = fluentcrm_get_custom_contact_fields();

		if ( empty( $custom_fields ) || ! is_array( $custom_fields ) ) {
			return $choices;
		}

		foreach ( $custom_fields as $custom_field ) {
			if ( empty( $custom_field['slug'] ) ) {
				continue;
			}

			$choices[] = array(
				'label' => isset( $custom_field['label'] ) ? $custom_field['label'] : $custom_field['slug'],
				'value' => $custom_field['slug'],
			);
		}

		return $choices;
	}

	/**
	 * Existing FluentCRM tags as checkbox choices.
	 *
	 * @return array
	 */
	private function tag_choices() {
		$choices = array();

		if ( ! class_exists( '\FluentCrm\App\Models\Tag' ) ) {
			return $choices;
		}

		$tags = \FluentCrm\App\Models\Tag::orderBy( 'title', 'ASC' )->get();

		foreach ( $tags as $tag ) {
			$choices[] = array(
				'label' => $tag->title,
				'name'  => 'tag_' . $tag->id,
			);
		}

		return $choices;
	}

	/**
	 * Existing FluentCRM lists as checkbox choices.
	 *
	 * @return array
	 */
	private function list_choices() {
		$choices = array();

		if ( ! class_exists( '\FluentCrm\App\Models\Lists' ) ) {
			return $choices;
		}

		$lists = \FluentCrm\App\Models\Lists::orderBy( 'title', 'ASC' )->get();

		foreach ( $lists as $list ) {
			$choices[] = array(
				'label' => $list->title,
				'name'  => 'list_' . $list->id,
			);
		}

		return $choices;
	}

	// -------------------------------------------------------------------------
	// Feed processing
	// -------------------------------------------------------------------------

	/**
	 * Send the submission to FluentCRM.
	 *
	 * FluentCRM's createOrUpdate() looks the contact up by email address and
	 * updates the existing record when found, otherwise it creates a new one.
	 * Tags and lists are attached without detaching any the contact already has.
	 *
	 * @param array $feed  The feed being processed.
	 * @param array $entry The entry being processed.
	 * @param array $form  The form the entry belongs to.
	 *
	 * @return array|void
	 */
	public function process_feed( $feed, $entry, $form ) {
		if ( ! $this->is_fluentcrm_active() ) {
			$this->add_feed_error( esc_html__( 'Submission not sent to FluentCRM: FluentCRM is not active.', 'gravity-forms-to-fluentcrm' ), $feed, $entry, $form );
			return;
		}

		$field_map = $this->get_field_map_fields( $feed, 'contactFields' );

		$email = isset( $field_map['email'] ) ? $this->get_field_value( $form, $entry, $field_map['email'] ) : '';

		if ( ! is_email( $email ) ) {
			$this->add_feed_error( esc_html__( 'Submission not sent to FluentCRM: a valid email address is required.', 'gravity-forms-to-fluentcrm' ), $feed, $entry, $form );
			return;
		}

		$contact_data = array(
			'email'  => $email,
			'source' => 'Gravity Forms',
		);

		// Standard fields.
		foreach ( $field_map as $key => $field_id ) {
			if ( 'email' === $key || empty( $field_id ) ) {
				continue;
			}

			$value = $this->get_field_value( $form, $entry, $field_id );

			if ( rgblank( $value ) ) {
				continue;
			}

			if ( 'date_of_birth' === $key ) {
				$value = $this->normalize_date( $value );

				if ( ! $value ) {
					continue;
				}
			}

			$contact_data[ $key ] = $value;
		}

		// Custom fields.
		$custom_values = array();

		foreach ( $this->get_dynamic_field_map_fields( $feed, 'customFields' ) as $slug => $field_id ) {
			if ( empty( $slug ) || empty( $field_id ) ) {
				continue;
			}

			$value = $this->get_field_value( $form, $entry, $field_id );

			if ( ! rgblank( $value ) ) {
				$custom_values[ $slug ] = $value;
			}
		}

		if ( ! empty( $custom_values ) ) {
			$contact_data['custom_values'] = $custom_values;
		}

		// Tags and lists selected on the feed.
		$tags = $this->get_checked_ids( $feed, 'tag_', $this->tag_choices() );

		if ( ! empty( $tags ) ) {
			$contact_data['tags'] = $tags;
		}

		$lists = $this->get_checked_ids( $feed, 'list_', $this->list_choices() );

		if ( ! empty( $lists ) ) {
			$contact_data['lists'] = $lists;
		}

		$status                 = rgars( $feed, 'meta/contactStatus' );
		$contact_data['status'] = in_array( $status, array( 'subscribed', 'pending' ), true ) ? $status : 'subscribed';

		/**
		 * Filters the contact data before it is sent to FluentCRM.
		 *
		 * @param array $contact_data The data passed to FluentCrmApi('contacts')->createOrUpdate().
		 * @param array $feed         The feed being processed.
		 * @param array $entry        The entry being processed.
		 * @param array $form         The form the entry belongs to.
		 */
		$contact_data = apply_filters( 'gf_fluentcrm_contact_data', $contact_data, $feed, $entry, $form );

		$contact = FluentCrmApi( 'contacts' )->createOrUpdate( $contact_data );

		if ( ! $contact ) {
			$this->add_feed_error( esc_html__( 'FluentCRM did not return a contact. The submission may not have been recorded.', 'gravity-forms-to-fluentcrm' ), $feed, $entry, $form );
			return;
		}

		// Trigger the confirmation email for new pending contacts.
		if ( 'pending' === $contact->status ) {
			$contact->sendDoubleOptinEmail();
		}

		$this->add_note(
			$entry['id'],
			sprintf(
				/* translators: %d: FluentCRM contact ID. */
				esc_html__( 'Contact synced to FluentCRM (contact ID: %d).', 'gravity-forms-to-fluentcrm' ),
				$contact->id
			),
			'success'
		);

		/**
		 * Fires after a contact has been created or updated in FluentCRM.
		 *
		 * @param object $contact The FluentCRM Subscriber model instance.
		 * @param array  $feed    The feed being processed.
		 * @param array  $entry   The entry being processed.
		 * @param array  $form    The form the entry belongs to.
		 */
		do_action( 'gf_fluentcrm_after_contact_sync', $contact, $feed, $entry, $form );

		return $entry;
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * @return bool
	 */
	private function is_fluentcrm_active() {
		return function_exists( 'FluentCrmApi' );
	}

	/**
	 * Collect the IDs of the checked tag/list checkboxes from the feed meta.
	 *
	 * @param array  $feed    The feed being processed.
	 * @param string $prefix  Checkbox name prefix ('tag_' or 'list_').
	 * @param array  $choices The available choices.
	 *
	 * @return int[]
	 */
	private function get_checked_ids( $feed, $prefix, $choices ) {
		$ids = array();

		foreach ( $choices as $choice ) {
			if ( empty( $choice['name'] ) ) {
				continue;
			}

			if ( rgars( $feed, 'meta/' . $choice['name'] ) ) {
				$ids[] = (int) substr( $choice['name'], strlen( $prefix ) );
			}
		}

		return $ids;
	}

	/**
	 * Convert a mapped date value to the Y-m-d format FluentCRM expects.
	 *
	 * @param string $value Raw field value.
	 *
	 * @return string Empty string when the value cannot be parsed.
	 */
	private function normalize_date( $value ) {
		$timestamp = strtotime( $value );

		return $timestamp ? gmdate( 'Y-m-d', $timestamp ) : '';
	}
}
