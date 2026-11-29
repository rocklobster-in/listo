<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'wp_abilities_api_categories_init', 'listo_register_categories' );

function listo_register_categories() {
	wp_register_ability_category(
		'standardized-dataset',
		array(
			'label' => __( 'Standardized Dataset', 'listo' ),
			'description' => __( "Abilities that return a dataset specified by an international standard.", 'listo' ),
		)
	);
}

add_action( 'wp_abilities_api_init', 'listo_register_abilities' );

function listo_register_abilities() {
	wp_register_ability(
		'listo/get-countries',
		listo_get_ability_args( array(
			'label' => __( 'Get Countries List', 'listo' ),
			'description' => __( "Returns a list of countries and dependent territories based on the ISO 3166 standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'countries', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-countries-a2a3',
		listo_get_ability_args( array(
			'label' => __( 'Get Country Code Mapping', 'listo' ),
			'description' => __( "Returns a mapping table of the ISO 3166 country codes. The key is the country's Alpha-2 code; the value is the Alpha-3 code, respectively.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'countries_a2a3', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-emoji-flags',
		listo_get_ability_args( array(
			'label' => __( 'Get Unicode Emoji Flag Sequences', 'listo' ),
			'description' => __( "Returns a list of Unicode emoji flag sequences.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'emoji_flags', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-telephone-country-codes',
		listo_get_ability_args( array(
			'label' => __( 'Get Telephone Country Code Mapping', 'listo' ),
			'description' => __( "Returns a mapping table of country calling codes based on E.164. The key is the country's ISO 3166 Alpha-3 code; the value is the calling code, respectively.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'telephone_country_codes', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ar-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Argentina Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Argentina based on the ISO 3166-2:AR standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'ar_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-bo-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Bolivia Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Bolivia based on the ISO 3166-2:BO standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'bo_subdivisions', $options );
			},
		) )
	);
}

function listo_get_ability_args( $args = array() ): array {
	return wp_parse_args( $args, array(
		'category' => 'standardized-dataset',
		'input_schema' => array(
			'type' => array( 'object', 'null' ),
		),
		'output_schema' => array(
			'type' => 'object',
		),
		'permission_callback' => '__return_true',
		'meta' => array(
			'annotations' => array(
				'readonly' => true,
				'destructive' => false,
			),
		),
	) );
}
