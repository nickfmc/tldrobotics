<?php
/**
 * One-off content update: apply the final approved copy (docs dated
 * 2026-11-17) to the five use cases, the Contact page and form, and the News
 * category name. The archive heroes live in patterns and need no DB change.
 *
 * Dry run:  wp eval-file wp-content/themes/tldrobotics/migrations/update-approved-copy.php
 * Apply:    wp eval-file wp-content/themes/tldrobotics/migrations/update-approved-copy.php apply
 *
 * Posts and pages get a revision. Safe to re-run.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

/* -------------------------------------------------------------------------
 * Use cases
 * ---------------------------------------------------------------------- */

$tow_intro = 'an electric autonomous tow tractor from TLD Robotics rated to pull up to 14 metric tons';

$use_cases = array(

	array(
		'find'       => array( 'bmw-autonomous-tow-tractor', 'dingolfing-autonomous-tow-tractor' ),
		'slug'       => 'dingolfing-autonomous-tow-tractor',
		'meta_title' => 'Autonomous Tow Tractor at Dingolfing | TLD Robotics',
		'meta_desc'  => 'Discover how a luxury car manufacturer uses an autonomous tow tractor for outdoor material transport, supporting automotive manufacturing logistics at its Dingolfing factory.',
		'title'      => 'Autonomous Tow Tractor at Dingolfing',
		'hero'       => 'German Luxury Car Manufacturer Scales Driverless Outdoor Towing from One Shift to Three',
		'subhead'    => "To keep a key outdoor production flow moving regardless of driver availability, a German luxury car manufacturer replaced a manual tow tractor with an EZTow autonomous tow tractor from TLD Robotics. As a year of harsh weather and steady operation confirmed the EZTow's reliability, BMW Group expanded the route to run around the clock.",
		'glance'     => array(
			'Customer'    => 'BMW Group Plant Dingolfing, Germany',
			'Industry'    => 'Automotive Manufacturing',
			'Application' => 'Outdoor material transport automation',
			'Vehicle'     => 'EZTow autonomous tow tractor with three trailers',
			'Operation'   => 'Level 4 autonomy with no onboard attendant, three shifts',
		),
		'sections'   => array(
			array(
				'h2' => 'Automating Outdoor Material Transport at BMW',
				'p'  => array(
					"Dingolfing, Germany, is the BMW Group's largest vehicle production site in Europe. Inside its production halls, logistics already run on automation, from indoor tugger trains and smart transport robots to automated forklifts.",
					"BMW's next step was to bring that same dependability outdoors. The plant chose an autonomous tow tractor, the EZTow from TLD Robotics, to automate outdoor material transport for PHS-hardened sheet metal parts on a route within its production flows.",
				),
			),
			array(
				'h2' => 'The Challenge: Towing Heavy Sheet Metal Through Outdoor Plant Traffic',
				'p'  => array(
					'In automotive manufacturing logistics, outdoor routes bring variables that indoor automated guided vehicles never face. Vehicles share space with existing plant traffic, weather changes from shift to shift, and a tow train carrying heavy sheet metal has to move predictably through it all.',
					'To keep this flow running without depending on driver availability, BMW needed an autonomous vehicle that could handle all of those conditions.',
				),
			),
			array(
				'h2' => 'The Solution: An Autonomous Tugger Train Built for Outdoor Routes',
				'p'  => array(
					"EZTow is an electric autonomous tow tractor rated to pull up to 14 metric tons. At Dingolfing, EZTow pulls three trailers as an autonomous tugger train more than 16 meters long and travels at an automated speed of 10 km/h. GPS satellite navigation and lidar build a 3D map of the surroundings, so the vehicle can safely navigate the plant's outdoor environment with centimeter-level precision while fitting into existing traffic infrastructure.",
					"Because EZTow runs at Level 4 autonomy, no one rides on board. BMW's local operation team supervises and maintains the vehicle alongside the plant's indoor AGVs, which brings outdoor towing into routines the team already knows.",
				),
			),
			array(
				'h2'   => 'The Results: Expansion Backed by Performance',
				'p'    => array(
					'BMW started with EZTow on a single shift and watched how the route performed before committing more hours to it. Over the following year, operation stayed smooth and dependable through diverse outdoor conditions, so the BMW plant expanded EZTow to three shifts for around-the-clock automation. Each step came only after the results supported it, which made the expansion a measured decision rather than a leap of faith.',
				),
				'list' => array(
					'Level 4 operation with no attendant on board',
					'Expanded from one to three shifts within a year',
					'Replaced a manual tow tractor on a key outdoor route',
					'Integrated with existing plant traffic and the team that maintains the indoor AGVs',
				),
			),
			array(
				'h2' => 'What Dingolfing Shows About Automotive Manufacturing Logistics',
				'p'  => array(
					"BMW's experience with EZTow at Dingolfing shows that driverless towing can carry a real production flow outdoors, not just a pilot route. For automotive manufacturing logistics teams, the path is practical. Start on one critical route, measure performance in real conditions, then add shifts and vehicles. As more vehicles run on a single site, the knowledge, support infrastructure and maintenance capacity built around them add up, which strengthens the return on the investment.",
				),
			),
		),
		'cta'        => 'See What Autonomous Towing Could Do on Your Outdoor Routes',
	),

	array(
		'find'       => array( 'bosch-autonomous-tow-tractor' ),
		'slug'       => 'bosch-autonomous-tow-tractor',
		'meta_title' => 'Bosch Uses Autonomous Tow Tractor - TLD Robotics',
		'meta_desc'  => 'See how a Bosch manufacturing site uses an autonomous tow tractor for 3-shift outdoor intralogistics and automated material flow.',
		'title'      => 'Bosch Uses Autonomous Tow Tractor for 3-Shift Logistics',
		'hero'       => 'Bosch Takes a 2.5 km Outdoor Route to Three-Shift Driverless Towing in Three Weeks',
		'subhead'    => 'To automate a critical manufacturing flow at its plant in Blaj, Romania, Bosch deployed an EZTow autonomous tow tractor from TLD Robotics on a 2.5 km outdoor circuit. EZTow now runs three shifts a day, seven days a week, with no driver on board.',
		'glance'     => array(
			'Customer'    => 'Bosch, Blaj, Romania',
			'Industry'    => 'Automotive Manufacturing',
			'Application' => 'Outdoor intralogistics',
			'Vehicle'     => 'EZTow autonomous tow tractor',
			'Route'       => '2.5 km outdoor circuit',
			'Operation'   => 'Three shifts a day, seven days a week',
		),
		'sections'   => array(
			array(
				'h2' => 'Automating Outdoor Intralogistics and Material Flow',
				'p'  => array(
					'At its plant in Blaj, Romania, Bosch moves materials for a critical manufacturing flow along a 2.5 km outdoor circuit. That route has to keep running around the clock to support production.',
					'The Bosch autonomous tow tractor deployment put EZTow from TLD Robotics on that circuit in 2024. It was the first EZTow deployment in Romania, and the first step toward possible use at other Bosch sites.',
				),
			),
			array(
				'h2' => 'The Challenge: Running a Long Outdoor Circuit Around the Clock',
				'p'  => array(
					'A 2.5 km outdoor route is a demanding job for any autonomous vehicle. Along the way, the vehicle has to handle intersections, pedestrian crossings, and obstacles while keeping materials moving on schedule. Because the flow is critical to production, the route also has to run every shift, every day of the week.',
					'The economics had to work, too. To make automation worthwhile in a competitive manufacturing environment, Bosch needed an autonomous vehicle that could handle the full circuit safely, run around the clock, and go live quickly.',
				),
			),
			array(
				'h2' => 'The Solution: Deploying an Autonomous Tow Tractor on a 2.5 km Circuit',
				'p'  => array(
					"To overcome these challenges, Bosch deployed EZTow, {$tow_intro}.",
					'To navigate the circuit safely, the EZTow uses a range of sensors and cameras that process data in real time. It keeps centimeter-level positioning at all times and detects obstacles at long range. Vehicle-to-infrastructure communication and predictive control help it make decisions at intersections and pedestrian crossings.',
					"To go live quickly, the TLD Robotics team took the deployment from setup to full three-shift operation in three weeks. Bosch's logistics team described the solution as easy to integrate into the existing manufacturing flow.",
				),
			),
			array(
				'h2'    => 'The Results: Three Shifts a Day, Seven Days a Week',
				'p'     => array(
					"Within weeks of setup, the EZTow was running Bosch's 2.5 km circuit three shifts a day, seven days a week. That steady schedule turned driverless towing into a dependable part of the plant's daily operations. The deployment also gives Bosch a working model it can extend to other sites.",
				),
				'list'  => array(
					'Three-shift operation, seven days a week, with no driver onboard',
					'Full deployment on a 2.5 km outdoor circuit in three weeks',
					'First EZTow deployment in Romania',
					'Groundwork for possible use at other Bosch sites',
				),
				'quote' => array( '"The deployment was fast and efficient, and the solution easy to integrate."', 'Sorin Stan, Head of Physical Logistics, Bosch Romania' ),
			),
			array(
				'h2' => 'What Blaj Shows About Manufacturing Material Flow Automation',
				'p'  => array(
					"Bosch's experience in Blaj shows that 3-shift autonomous logistics doesn't need a long rollout. The plant went from setup to round-the-clock operation in weeks, on a route with real traffic and pedestrian crossings.",
					'If your plant runs a critical outdoor flow, our team can help you scope how quickly it could run without a driver.',
				),
			),
		),
		'cta'        => 'See How Fast Driverless Towing Could Run Your Outdoor Routes',
	),

	array(
		'find'       => array( 'daimler-truck-autonomous-material-handling' ),
		'slug'       => 'daimler-truck-autonomous-material-handling',
		'meta_title' => 'Daimler Truck Autonomous Material Handling - TLD Robotics',
		'meta_desc'  => 'See how Daimler Truck uses autonomous material handling to connect indoor and outdoor material flows and automate production parts transport.',
		'title'      => 'Autonomous Material Handling at Major Assembly Plant in Germany',
		'hero'       => 'Major Assembly Plant in Germany Takes Parts Delivery Automation Beyond the Factory Door',
		'subhead'    => "To move production parts from storage to the assembly line on a route that conventional indoor AGVs can't cover, Daimler Truck's Wörth plant deployed an EZTow autonomous tow tractor from TLD Robotics. Connected to the plant's warehouse management system, the EZTow runs the full 900-meter indoor-outdoor route across two shifts a day.",
		'glance'     => array(
			'Customer'    => 'Daimler Truck AG, Wörth Plant, Germany',
			'Industry'    => 'Truck Manufacturing',
			'Application' => 'Indoor-outdoor material flow automation',
			'Vehicle'     => 'EZTow autonomous tow tractor',
			'Route'       => '900 meters, from storage area to assembly line',
			'Operation'   => 'Two shifts per day',
		),
		'sections'   => array(
			array(
				'h2' => 'Connecting Indoor and Outdoor Production Material Flow',
				'p'  => array(
					"At its truck assembly plant in Wörth, Germany, Daimler Truck moves parts and materials across an extensive production site, from storage areas to the assembly line. Much of that journey happens outdoors, where conventional automated guided vehicles, built for indoor operation, can't follow.",
					'For autonomous material handling, Daimler Truck deployed an EZTow from TLD Robotics to take over production parts transport on a single route that runs through both indoor and outdoor areas.',
				),
			),
			array(
				'h2' => 'The Challenge: Carrying Parts from Storage to Assembly Across Indoor and Outdoor Zones',
				'p'  => array(
					"Indoor-outdoor material flow automation asks more of a vehicle than an indoor-only route does. Outside the building, the vehicle has to share space with the site's mixed traffic and handle changing conditions while keeping the assembly line supplied. Conventional AGVs tend to rely on fixed guidance such as magnetic tape or reflectors, which doesn't carry over to open outdoor areas.",
					"To automate the full route without splitting it at the building door, Daimler Truck needed an autonomous vehicle that could navigate both environments, operate safely in mixed traffic, and connect with the plant's existing logistics systems.",
				),
			),
			array(
				'h2' => 'The Solution: Deploying an Autonomous Tow Tractor for Production Parts Transport',
				'p'  => array(
					"To overcome these challenges, Daimler Truck deployed EZTow, {$tow_intro}. Programming of the 900-meter route began in November 2021. EZTow now moves parts and materials from the storage area to the assembly line at 10 km/h, operating mainly outdoors.",
					"To navigate both environments, EZTow combines data from an array of onboard sensors with GPS. This gives the vehicle centimeter-level positioning in the site's mixed traffic without magnetic tape, reflectors or other fixed guidance along the route.",
					"To fit into existing logistics, EZTow is connected to EZFleet, TLD Robotics' fleet management software. Through warehouse fleet integration, EZFleet links to standard warehouse management systems, so the plant's team can monitor and control operations remotely at any time. During the pilot, an employee supervised the otherwise autonomous vehicle to make sure the integration into the plant's logistics workflow was successful.",
				),
			),
			array(
				'h2'   => 'The Results: Two Shifts a Day on One Connected Route',
				'p'    => array(
					'Daimler Truck began with a supervised pilot, which gave the logistics team time to bring EZTow into daily operations before relying on it fully. EZTow now covers two shifts a day on the full route, delivering production parts from storage to assembly through both indoor and outdoor areas.',
				),
				'list' => array(
					'One autonomous vehicle covering the full storage-to-assembly route, indoors and out',
					'Two shifts per day of automated parts delivery',
					"Remote monitoring and control through the plant's warehouse management system",
					'No fixed guidance infrastructure along the route',
				),
			),
			array(
				'h2' => 'What Wörth Shows About Automating Production Parts Transport',
				'p'  => array(
					"Daimler Truck's experience at Wörth proves that automation doesn't have to stop at the building door. When one autonomous vehicle can carry parts across indoor and outdoor zones and report into the warehouse management system the team already uses, manufacturers can automate complete routes without any friction.",
					'If your plant moves parts between storage and assembly, and part of that route runs outdoors, the same approach can work for you. Our team can walk your route with you and show you what it would take to automate it end to end.',
				),
			),
		),
		'cta'        => 'See How Autonomous Material Handling Could Connect Your Production Routes',
	),

	array(
		'find'       => array( 'john-deere-autonomous-tow-tractor' ),
		'slug'       => 'john-deere-autonomous-tow-tractor',
		'meta_title' => 'John Deere Uses Autonomous Tow Tractor - TLD Robotics',
		'meta_desc'  => 'See how John Deere uses an autonomous tow tractor to automate tractor parts logistics and outdoor material handling with driverless towing.',
		'title'      => 'John Deere Uses Autonomous Tow Tractor for Parts Logistics',
		'hero'       => 'John Deere Tests Driverless Towing in an Illinois Winter, Takes it Global',
		'subhead'    => 'To automate parts flows that run outside its factory buildings, John Deere tested an EZTow autonomous tow tractor from TLD Robotics at Harvester Works in East Moline, Illinois. After EZTow moved combine harvester cabs through mixed traffic and winter conditions, John Deere selected it for supply across its global operations.',
		'glance'     => array(
			'Customer'    => 'John Deere Harvester Works, East Moline, Illinois, USA',
			'Industry'    => 'Agricultural Equipment Manufacturing',
			'Application' => 'Outdoor material handling',
			'Vehicle'     => 'EZTow autonomous tow tractor',
			'Route'       => 'Exterior route from staging areas to the assembly line',
			'Outcome'     => 'Selected as a global supplier to John Deere',
		),
		'sections'   => array(
			array(
				'h2' => 'Automating Tractor Parts Transport and Material Handling',
				'p'  => array(
					'At Harvester Works in East Moline, Illinois, John Deere builds combine harvesters. Large assemblies like combine cabs have to move from staging areas to the assembly line, and part of that trip runs outdoors.',
					'The John Deere autonomous tow tractor proof of concept took place at Harvester Works in 2023. John Deere put EZTow from TLD Robotics on that exterior route to see whether driverless towing could handle it.',
				),
			),
			array(
				'h2' => 'The Challenge: Moving Combine Cabs Outdoors Through Traffic and Winter Weather',
				'p'  => array(
					"Outdoor routes are where most plant automation stops. Vehicles share the road with other traffic, and in Illinois, winter brings snow, ice, and cold that indoor automated guided vehicles aren't built for. The loads are large, and the assembly line depends on them arriving.",
					'To automate this flow, John Deere needed an autonomous vehicle that could tow heavy assemblies outdoors, navigate mixed traffic and keep running through winter conditions.',
				),
			),
			array(
				'h2' => 'The Solution: Deploying an Autonomous Tugger Train on an Exterior Route',
				'p'  => array(
					"To overcome these challenges, John Deere deployed EZTow, {$tow_intro}. During the proof of concept, EZTow ran as an autonomous tugger train, towing combine harvester cabs from staging areas to the assembly line.",
					'To navigate mixed traffic, EZTow uses a range of sensors and cameras that process data in real time. This lets the vehicle detect and respond to other traffic on the route.',
					'Because the proof of concept ran through an Illinois winter, the team was able to verify how EZTow can navigate an exterior route in cold and snow. That gave John Deere a real-world look at how driverless towing performs in the conditions its plants face every year.',
				),
			),
			array(
				'h2'   => 'The Results: From Proof of Concept to Global Supplier',
				'p'    => array(
					'The proof-of-concept stage gave John Deere the evidence it needed. In March 2024, John Deere selected EZTow for supply across its global operations, adding TLD Robotics to its supplier base.',
				),
				'list' => array(
					'Completed a proof of concept on an exterior route at Harvester Works',
					'Moved combine harvester cabs from staging to the assembly line',
					'Navigated mixed traffic and Illinois winter conditions',
					'Selected to supply EZTow to John Deere globally',
				),
			),
			array(
				'h2' => 'What Harvester Works Shows About Outdoor Material Handling',
				'p'  => array(
					'John Deere tested EZTow in some of the toughest conditions a Midwest plant can offer before committing to it globally. The same approach applies to tractor parts logistics automation and other heavy-equipment flows where routes run between buildings. If your plant moves large assemblies outdoors, our team can help you test driverless towing on your own route.',
				),
			),
		),
		'cta'        => 'See How Driverless Towing Could Handle Your Outdoor Routes',
	),

	array(
		'find'       => array( 'narita-airport-autonomous-baggage-tractor' ),
		'slug'       => 'narita-airport-autonomous-baggage-tractor',
		'meta_title' => 'Narita Airport Autonomous Baggage Tractor - TLD Robotics',
		'meta_desc'  => 'See how an autonomous baggage tractor at Narita Airport supports driverless baggage transport and more automated airport ground operations.',
		'title'      => 'Autonomous Baggage Tractor at Narita Airport',
		'hero'       => 'Japan Airlines Automates Baggage Transport at Narita Airport',
		'subhead'    => "To keep checked baggage moving as Japan's working-age population shrinks, Japan Airlines (JAL) began testing an EZTow autonomous baggage tractor from TLD Robotics at Narita International Airport in 2019. In December 2025, JAL moved the EZTow to Level 4 operation, carrying checked baggage between Terminal 2 and its satellite with no driver on board.",
		'glance'     => array(
			'Customer'    => 'Japan Airlines (JAL) at Narita International Airport, Japan',
			'Industry'    => 'Airport Ground Handling',
			'Application' => 'Driverless baggage transport',
			'Vehicle'     => 'EZTow autonomous baggage tractor',
			'Route'       => 'Terminal 2 main building to satellite terminal',
			'Operation'   => 'Level 4 autonomy with no driver onboard',
		),
		'sections'   => array(
			array(
				'h2' => 'Driverless Baggage Transport for Airport Operations',
				'p'  => array(
					'At Narita International Airport, Japan Airlines moves checked baggage between the Terminal 2 main building and its satellite terminal. The run is repetitive and covers a long distance across a busy ramp shared with aircraft, ground vehicles and staff.',
					"With the EZTow autonomous baggage tractor, Narita Airport's Terminal 2 now runs that route with no one behind the wheel. JAL and TLD Robotics took the deployment from a pilot in 2019 to fully driverless Level 4 operation in December 2025.",
				),
			),
			array(
				'h2' => 'The Challenge: Moving Checked Baggage Across a Crowded Ramp With Fewer Drivers',
				'p'  => array(
					"Airport baggage handling automation has to work in one of the busiest settings an autonomous vehicle can face. Narita's restricted area is shared by aircraft, specialized ground vehicles and ground staff. The baggage route also crosses vehicle roads and aircraft parking areas near the satellite. Meanwhile, Japan's shrinking working-age population is making ramp roles like baggage tractor driving harder to fill.",
					'To keep baggage moving and free up staff for work that needs people, JAL needed an autonomous baggage tractor that could operate safely in this mixed traffic, meet regulatory requirements, and eventually run without anyone onboard.',
				),
			),
			array(
				'h2' => 'The Solution: Deploying an Autonomous Baggage Tractor in Stages',
				'p'  => array(
					"To overcome these challenges, JAL deployed EZTow, {$tow_intro}. JAL then brought it into operation one stage at a time.",
					"The program started with a pilot from October 2019 to March 2020, run with Narita International Airport Corporation (NAA) under a program offered by Japan's Ministry of Land, Infrastructure, Transport and Tourism. During the pilot, EZTow carried air cargo and checked baggage on Terminal 2 vehicle roads and in aircraft parking areas near the satellite terminals.",
					"In 2022, the EZTow began regular runs on Narita's vehicle roads at the equivalent of Level 3, with a driver on board to step in if needed. This phase gave JAL years of operating experience in live ramp traffic before Japan's civil aviation authorities approved the move to Level 4.",
				),
			),
			array(
				'h2'   => 'The Results: Fully Driverless Baggage Runs at Narita',
				'p'    => array(
					"On December 15, 2025, JAL moved its EZTow tractors at Narita to Level 4 autonomy, meaning fully driverless operation under specified conditions. Two EZTow units now carry checked baggage between the Terminal 2 main building and the satellite with no driver onboard. The launch was part of Japan's first simultaneous Level 4 rollout at two airports, alongside Haneda. JAL plans to keep adding units, routes and operating areas.",
				),
				'list' => array(
					'Level 4 operation with no driver on board since December 2025',
					'Checked baggage moved between Terminal 2 and its satellite terminal',
					'Progressed from pilot (2019) to Level 3 (2022) to Level 4 (2025)',
					"Part of Japan's first simultaneous Level 4 launch at two airports",
				),
			),
			array(
				'h2' => 'What Narita Shows About Autonomous Airport Ground Operations',
				'p'  => array(
					"JAL didn't stop at Narita. In October 2026, the airline launched Level 4 EZTow operations at Fukuoka Airport, its third airport with driverless towing. If your airport or ground handling team is looking at autonomous airport ground operations, our team can help you find the baggage or cargo routes that are ready to automate first.",
				),
			),
		),
		'cta'        => 'See Which of Your Airside Routes Are Ready for Driverless Towing',
	),
);

/**
 * Build the post body as block markup: the At a Glance panel, then the sections.
 */
$build_content = function ( array $uc, int $post_id ): string {
	$out   = array();
	$items = '';
	foreach ( $uc['glance'] as $label => $value ) {
		$items .= "<!-- wp:list-item -->\n<li><strong>" . esc_html( $label ) . ':</strong> ' . esc_html( $value ) . "</li>\n<!-- /wp:list-item -->\n\n";
	}
	$gb    = sprintf( 'f5%06x', $post_id );
	$out[] = '<!-- wp:generateblocks/element {"uniqueId":"' . $gb . '","tagName":"div","className":"c-use-case-glance pat-use-case-glance"} -->' . "\n"
		. '<div class="c-use-case-glance pat-use-case-glance">' . "\n"
		. "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">At a Glance</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . rtrim( $items ) . "</ul>\n<!-- /wp:list -->\n"
		. "</div>\n<!-- /wp:generateblocks/element -->";

	foreach ( $uc['sections'] as $section ) {
		$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $section['h2'] ) . "</h2>\n<!-- /wp:heading -->";

		foreach ( $section['p'] as $p ) {
			$out[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->";
		}
		if ( ! empty( $section['list'] ) ) {
			$li = '';
			foreach ( $section['list'] as $entry ) {
				$li .= "<!-- wp:list-item -->\n<li>" . esc_html( $entry ) . "</li>\n<!-- /wp:list-item -->\n\n";
			}
			$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . rtrim( $li ) . "</ul>\n<!-- /wp:list -->";
		}
		if ( ! empty( $section['quote'] ) ) {
			$out[] = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . esc_html( $section['quote'][0] ) . "</p>\n<!-- /wp:paragraph --><cite>" . esc_html( $section['quote'][1] ) . "</cite></blockquote>\n<!-- /wp:quote -->";
		}
	}

	return implode( "\n\n", $out ) . "\n";
};

kses_remove_filters();

foreach ( $use_cases as $uc ) {
	$post = null;
	foreach ( $uc['find'] as $slug ) {
		$found = get_posts( array( 'post_type' => 'use-case', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found ) {
			$post = $found[0];
			break;
		}
	}
	if ( ! $post ) {
		WP_CLI::warning( "Use case not found: {$uc['slug']}" );
		continue;
	}

	$content = $build_content( $uc, $post->ID );
	$meta    = array(
		'_yoast_wpseo_title'    => $uc['meta_title'],
		'_yoast_wpseo_metadesc' => $uc['meta_desc'],
		'use_case_hero_heading' => $uc['hero'],
		'use_case_cta_heading'  => $uc['cta'],
	);

	$changes = array();
	if ( $post->post_title !== $uc['title'] ) { $changes[] = 'title'; }
	if ( $post->post_name !== $uc['slug'] ) { $changes[] = "slug ({$post->post_name} → {$uc['slug']})"; }
	if ( $post->post_excerpt !== $uc['subhead'] ) { $changes[] = 'hero subhead'; }
	if ( trim( $post->post_content ) !== trim( $content ) ) { $changes[] = 'body'; }
	foreach ( $meta as $key => $value ) {
		if ( get_post_meta( $post->ID, $key, true ) !== $value ) { $changes[] = $key; }
	}

	if ( ! $changes ) {
		WP_CLI::log( "use case #{$post->ID} {$uc['slug']}: up to date." );
		continue;
	}
	WP_CLI::log( "use case #{$post->ID} {$uc['slug']}: " . implode( ', ', $changes ) );

	if ( $apply ) {
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post->ID, $key, wp_slash( $value ) );
		}
		$result = wp_update_post(
			wp_slash(
				array(
					'ID'           => $post->ID,
					'post_title'   => $uc['title'],
					'post_name'    => $uc['slug'],
					'post_excerpt' => $uc['subhead'],
					'post_content' => $content,
				)
			),
			true
		);
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "updated #{$post->ID}" );
	}
}

/* -------------------------------------------------------------------------
 * Contact page: rebuilt from the launchpad/page-contact pattern
 * ---------------------------------------------------------------------- */

$contact = get_page_by_path( 'contact' );
$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'launchpad/page-contact' );

if ( $contact && $pattern ) {
	$content = trim( $pattern['content'] ) . "\n";
	if ( trim( $contact->post_content ) === trim( $content ) ) {
		WP_CLI::log( "contact page #{$contact->ID}: up to date." );
	} else {
		WP_CLI::log( "contact page #{$contact->ID}: content differs from the approved pattern." );
		if ( $apply ) {
			$result = wp_update_post( wp_slash( array( 'ID' => $contact->ID, 'post_content' => $content ) ), true );
			is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( 'contact page updated' );
		}
	}
} else {
	WP_CLI::warning( 'Contact page or its pattern not found.' );
}

/* -------------------------------------------------------------------------
 * Contact form (Gravity Forms)
 * ---------------------------------------------------------------------- */

if ( class_exists( 'GFAPI' ) ) {
	$form = null;
	foreach ( GFAPI::get_forms() as $candidate ) {
		if ( 'Contact' === $candidate['title'] ) {
			$form = $candidate;
			break;
		}
	}

	if ( $form ) {
		$changes = array();
		$topics  = array( 'Product Information', 'Request a Consultation', 'Airport Applications', 'Industrial Applications', 'Service / Support', 'Partnership Inquiry', 'Media Inquiry', 'Other' );
		$consent = 'The personal data that you enter into the present webform is collected and processed by TLD Robotics to review and respond to your request. By clicking on “Submit”, you indicate your agreement to this processing. You can withdraw your consent at any time by emailing <a href="mailto:privacy@tld-robotics.com">privacy@tld-robotics.com</a>.';
		$confirm = 'Thank you for contacting TLD Robotics. A representative will be in touch soon.';

		foreach ( $form['fields'] as $i => $field ) {
			$is_topic = false !== stripos( $field->label, 'enquiry about' ) || false !== stripos( $field->label, 'inquiry about' );

			if ( $is_topic && ( 'select' !== $field->type || 'What is your inquiry about?' !== $field->label || ! $field->isRequired
				|| wp_list_pluck( (array) $field->choices, 'text' ) !== $topics ) ) {
				$form['fields'][ $i ] = GF_Fields::create(
					array(
						'type'                 => 'select',
						'id'                   => $field->id,
						'formId'               => $form['id'],
						'label'                => 'What is your inquiry about?',
						'isRequired'           => true,
						'placeholder'          => 'Select an option',
						'size'                 => 'large',
						'layoutGridColumnSpan' => 12,
						'visibility'           => 'visible',
						'pageNumber'           => 1,
						'choices'              => array_map(
							function ( $topic ) {
								return array( 'text' => $topic, 'value' => $topic, 'isSelected' => false, 'price' => '' );
							},
							$topics
						),
					)
				);
				$changes[] = 'inquiry field → required dropdown';
			}
			if ( 'consent' === $field->type && $field->checkboxLabel !== $consent ) {
				$form['fields'][ $i ]->checkboxLabel = $consent;
				$changes[]                           = 'consent copy';
			}
		}
		foreach ( $form['confirmations'] as $id => $confirmation ) {
			if ( ! empty( $confirmation['isDefault'] ) && $confirmation['message'] !== $confirm ) {
				$form['confirmations'][ $id ]['message'] = $confirm;
				$changes[]                               = 'confirmation message';
			}
		}

		if ( ! $changes ) {
			WP_CLI::log( 'contact form: up to date.' );
		} else {
			WP_CLI::log( 'contact form: ' . implode( ', ', $changes ) );
			if ( $apply ) {
				$result = GFAPI::update_form( $form );
				is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( 'contact form updated' );
			}
		}
	} else {
		WP_CLI::warning( 'Gravity Forms form titled "Contact" not found.' );
	}
}

/* -------------------------------------------------------------------------
 * News filter: "Articles" is "Insights" in the approved outline
 * ---------------------------------------------------------------------- */

$articles = get_term_by( 'slug', 'articles', 'news-category' );
if ( $articles ) {
	WP_CLI::log( 'news category: Articles → Insights' );
	if ( $apply ) {
		$result = wp_update_term( $articles->term_id, 'news-category', array( 'name' => 'Insights', 'slug' => 'insights' ) );
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( 'news category renamed' );
	}
} else {
	WP_CLI::log( 'news category: up to date.' );
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run only. Add "apply" to write the changes.' );
}
