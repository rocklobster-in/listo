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

	wp_register_ability(
		'listo/get-br-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Brazil Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Brazil based on the ISO 3166-2:BR standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'br_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ch-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Switzerland Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Switzerland based on the ISO 3166-2:CH standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'ch_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-cl-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Chile Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Chile based on the ISO 3166-2:CL standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'cl_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-co-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Colombia Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Colombia based on the ISO 3166-2:CO standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'co_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-cr-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Costa Rica Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Costa Rica based on the ISO 3166-2:CR standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'cr_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-cu-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Cuba Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Cuba based on the ISO 3166-2:CU standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'cu_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-do-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Dominican Republic Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Dominican Republic based on the ISO 3166-2:DO standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'do_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ec-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Ecuador Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Ecuador based on the ISO 3166-2:EC standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'ec_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-gt-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Guatemala Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Guatemala based on the ISO 3166-2:GT standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'gt_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-hn-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Honduras Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Honduras based on the ISO 3166-2:HN standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'hn_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ht-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Haiti Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Haiti based on the ISO 3166-2:HT standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'ht_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-in-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get India Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of India based on the ISO 3166-2:IN standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'in_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-mx-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Mexico Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Mexico based on the ISO 3166-2:MX standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'mx_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ni-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Nicaragua Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Nicaragua based on the ISO 3166-2:NI standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'ni_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-pa-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Panama Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Panama based on the ISO 3166-2:PA standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'pa_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-pe-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Peru Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Peru based on the ISO 3166-2:PE standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'pe_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-pl-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Poland Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Poland based on the ISO 3166-2:PL standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'pl_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-py-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Paraguay Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Paraguay based on the ISO 3166-2:PY standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'py_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-sv-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get El Salvador Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of El Salvador based on the ISO 3166-2:SV standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'sv_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-us-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get United States Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of the United States based on the ISO 3166-2:US standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'us_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-uy-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Uruguay Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Uruguay based on the ISO 3166-2:UY standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'uy_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-ve-subdivisions',
		listo_get_ability_args( array(
			'label' => __( 'Get Venezuela Subdivisions List', 'listo' ),
			'description' => __( "Returns a list of subdivisions of Venezuela based on the ISO 3166-2:VE standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 've_subdivisions', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-currencies',
		listo_get_ability_args( array(
			'label' => __( 'Get Currencies List', 'listo' ),
			'description' => __( "Returns a list of currencies based on the ISO 4217 standard.", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'currencies', $options );
			},
		) )
	);

	wp_register_ability(
		'listo/get-time-zones',
		listo_get_ability_args( array(
			'label' => __( 'Get Time Zones List', 'listo' ),
			'description' => __( "Returns a list of time zones (UTC offsets).", 'listo' ),
			'execute_callback' => static function ( $options ) {
				return listo( 'time_zones', $options );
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
