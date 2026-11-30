<?php
/**
 * Compañía · sección "emp-mvv" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-mvv.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Mvv extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-mvv';
	}

	public function get_title() {
		return 'Compañía · emp-mvv';
	}

	protected static function definicion(): array {
		return array(
			'mvv_title' => array( 'html', 'Mvv título' ),
			'tabs_tab_filas' => array( 'lista', 'Pestañas pestaña (lista)', array(
				'tabs_tab_atributos' => array( 'diseno', 'Pestañas pestaña atributos (diseño)' ),
				'tabs_tab' => array( 'text', 'Pestañas pestaña' ),
			), '{{{ tabs_tab }}}' ),
			'tabs_lead' => array( 'text', 'Pestañas bajada' ),
			'tabs_card_title' => array( 'text', 'Pestañas tarjeta título' ),
			'tabs_card_text' => array( 'text', 'Pestañas tarjeta texto' ),
			'tabs_card_title_2' => array( 'text', 'Pestañas tarjeta título 2' ),
			'tabs_card_text_2' => array( 'text', 'Pestañas tarjeta texto 2' ),
			'tabs_card_title_3' => array( 'text', 'Pestañas tarjeta título 3' ),
			'tabs_card_text_3' => array( 'text', 'Pestañas tarjeta texto 3' ),
			'tabs_card_title_4' => array( 'text', 'Pestañas tarjeta título 4' ),
			'tabs_card_text_4' => array( 'text', 'Pestañas tarjeta texto 4' ),
			'tabs_lead_2' => array( 'text', 'Pestañas bajada 2' ),
			'tabs_card_title_5' => array( 'text', 'Pestañas tarjeta título 5' ),
			'tabs_card_text_5' => array( 'text', 'Pestañas tarjeta texto 5' ),
			'tabs_card_title_6' => array( 'text', 'Pestañas tarjeta título 6' ),
			'tabs_card_text_6' => array( 'text', 'Pestañas tarjeta texto 6' ),
			'tabs_card_title_7' => array( 'text', 'Pestañas tarjeta título 7' ),
			'tabs_card_text_7' => array( 'text', 'Pestañas tarjeta texto 7' ),
			'tabs_card_title_8' => array( 'text', 'Pestañas tarjeta título 8' ),
			'tabs_card_text_8' => array( 'text', 'Pestañas tarjeta texto 8' ),
			'tabs_lead_3' => array( 'text', 'Pestañas bajada 3' ),
			'tabs_card_title_9' => array( 'text', 'Pestañas tarjeta título 9' ),
			'tabs_card_text_9' => array( 'text', 'Pestañas tarjeta texto 9' ),
			'tabs_card_title_10' => array( 'text', 'Pestañas tarjeta título 10' ),
			'tabs_card_text_10' => array( 'text', 'Pestañas tarjeta texto 10' ),
			'tabs_card_title_11' => array( 'text', 'Pestañas tarjeta título 11' ),
			'tabs_card_text_11' => array( 'text', 'Pestañas tarjeta texto 11' ),
			'tabs_card_title_12' => array( 'text', 'Pestañas tarjeta título 12' ),
			'tabs_card_text_12' => array( 'text', 'Pestañas tarjeta texto 12' ),
			'tabs_card_title_13' => array( 'text', 'Pestañas tarjeta título 13' ),
			'tabs_card_text_13' => array( 'text', 'Pestañas tarjeta texto 13' ),
			'tabs_card_title_14' => array( 'text', 'Pestañas tarjeta título 14' ),
			'tabs_card_text_14' => array( 'text', 'Pestañas tarjeta texto 14' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-mvv is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-mvv__title">{{h:mvv_title}}</h2>


<div class="fs-emp-tabs wp-block-copilot-web-isigenere-emp-mvv" data-fs-emp-tabs>
	<div class="fs-emp-tabs__list" role="tablist">
					{{#tabs_tab_filas}}<button{{d:tabs_tab_atributos}}>{{t:tabs_tab}}</button>{{,}}
					{{/tabs_tab_filas}}
			</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--1" role="tabpanel" id="fs-emp-mvv-1-panel-0" aria-labelledby="fs-emp-mvv-1-tab-0">
			<p class="fs-emp-tabs__lead">{{t:tabs_lead}}</p>
			<div class="fs-emp-tabs__cards">
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.33301 21.6665H21.6663" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M7.58301 17.3335L17.333 7.5835L20.583 10.8335L10.833 20.5835H7.58301V17.3335Z" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.0003 3.25L20.5837 6.5V13C20.5837 17.3333 17.3337 20.5833 13.0003 21.6667C8.66699 20.5833 5.41699 17.3333 5.41699 13V6.5L13.0003 3.25Z" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.75 13.0002L11.9167 15.1668L16.25 10.8335" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_2}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_2}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.167 3.25H7.58366C7.00902 3.25 6.45792 3.47827 6.05159 3.8846C5.64527 4.29093 5.41699 4.84203 5.41699 5.41667V20.5833C5.41699 21.158 5.64527 21.7091 6.05159 22.1154C6.45792 22.5217 7.00902 22.75 7.58366 22.75H18.417C18.9916 22.75 19.5427 22.5217 19.9491 22.1154C20.3554 21.7091 20.5837 21.158 20.5837 20.5833V8.66667L15.167 3.25Z" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.167 3.25V8.66667H20.5837" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.75 14.0835H16.25M9.75 18.4168H14.0833" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_3}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_3}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M9.75 11.9165C11.5449 11.9165 13 10.4614 13 8.6665C13 6.87158 11.5449 5.4165 9.75 5.4165C7.95507 5.4165 6.5 6.87158 6.5 8.6665C6.5 10.4614 7.95507 11.9165 9.75 11.9165Z" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M3.25 21.6665C3.25 19.9426 3.93482 18.2893 5.15381 17.0703C6.37279 15.8513 8.02609 15.1665 9.75 15.1665C11.4739 15.1665 13.1272 15.8513 14.3462 17.0703C15.5652 18.2893 16.25 19.9426 16.25 21.6665" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.333 6.5C18.195 6.5 19.0216 6.84241 19.6311 7.4519C20.2406 8.0614 20.583 8.88805 20.583 9.75C20.583 10.612 20.2406 11.4386 19.6311 12.0481C19.0216 12.6576 18.195 13 17.333 13" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M19.4997 21.6668C19.3629 19.9971 18.5867 18.4448 17.333 17.3335" stroke="#57A232" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_4}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_4}}</p>
					</div>
							</div>
		</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--2" role="tabpanel" id="fs-emp-mvv-1-panel-1" aria-labelledby="fs-emp-mvv-1-tab-1" hidden>
			<p class="fs-emp-tabs__lead">{{t:tabs_lead_2}}</p>
			<div class="fs-emp-tabs__cards">
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13 22.75C18.3848 22.75 22.75 18.3848 22.75 13C22.75 7.61522 18.3848 3.25 13 3.25C7.61522 3.25 3.25 7.61522 3.25 13C3.25 18.3848 7.61522 22.75 13 22.75Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M3.25 13H22.75" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M16.25 13C16.25 9.48398 15.1096 6.06281 13 3.25C10.8904 6.06281 9.75 9.48398 9.75 13C9.75 16.516 10.8904 19.9372 13 22.75C15.1096 19.9372 16.25 16.516 16.25 13Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_5}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_5}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13 16.25C16.5899 16.25 19.5 13.3399 19.5 9.75C19.5 6.16015 16.5899 3.25 13 3.25C9.41015 3.25 6.5 6.16015 6.5 9.75C6.5 13.3399 9.41015 16.25 13 16.25Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.74967 15.167L7.58301 22.7503L12.9997 19.5003L18.4163 22.7503L16.2497 15.167" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_6}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_6}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10.833 14.0833C11.8455 15.0758 13.2068 15.6317 14.6247 15.6317C16.0425 15.6317 17.4038 15.0758 18.4163 14.0833L20.583 11.9167C21.3653 10.8736 21.7451 9.58329 21.6527 8.28269C21.5603 6.9821 21.0018 5.75849 20.0798 4.83651C19.1579 3.91453 17.9343 3.35606 16.6337 3.26363C15.3331 3.1712 14.0428 3.55102 12.9997 4.33334L11.9163 5.41667" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.1663 11.9166C14.1538 10.9241 12.7925 10.3682 11.3747 10.3682C9.95685 10.3682 8.59555 10.9241 7.58302 11.9166L5.41635 14.0832C4.63402 15.1263 4.25421 16.4166 4.34664 17.7172C4.43907 19.0178 4.99754 20.2414 5.91952 21.1634C6.8415 22.0854 8.06511 22.6438 9.3657 22.7363C10.6663 22.8287 11.9566 22.4489 12.9997 21.6666L14.083 20.5832" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_7}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_7}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M9.75 19.5H16.25" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.833 22.75H15.1663" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.9998 3.25C11.6321 3.31959 10.3214 3.81934 9.2546 4.67796C8.1878 5.53657 7.41943 6.71018 7.05911 8.03134C6.6988 9.35249 6.76495 10.7537 7.24813 12.035C7.7313 13.3164 8.60682 14.4124 9.74976 15.1667V18.4167H16.2498V15.1667C17.3927 14.4124 18.2682 13.3164 18.7514 12.035C19.2346 10.7537 19.3007 9.35249 18.9404 8.03134C18.5801 6.71018 17.8117 5.53657 16.7449 4.67796C15.6781 3.81934 14.3674 3.31959 12.9998 3.25Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_8}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_8}}</p>
					</div>
							</div>
		</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--3" role="tabpanel" id="fs-emp-mvv-1-panel-2" aria-labelledby="fs-emp-mvv-1-tab-2" hidden>
			<p class="fs-emp-tabs__lead">{{t:tabs_lead_3}}</p>
			<div class="fs-emp-tabs__cards">
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M9.75 19.5H16.25" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.833 22.75H15.1663" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.9998 3.25C11.6321 3.31959 10.3214 3.81934 9.2546 4.67796C8.1878 5.53657 7.41943 6.71018 7.05911 8.03134C6.6988 9.35249 6.76495 10.7537 7.24813 12.035C7.7313 13.3164 8.60682 14.4124 9.74976 15.1667V18.4167H16.2498V15.1667C17.3927 14.4124 18.2682 13.3164 18.7514 12.035C19.2346 10.7537 19.3007 9.35249 18.9404 8.03134C18.5801 6.71018 17.8117 5.53657 16.7449 4.67796C15.6781 3.81934 14.3674 3.31959 12.9998 3.25Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_9}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_9}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.0003 3.25L20.5837 6.5V13C20.5837 17.3333 17.3337 20.5833 13.0003 21.6667C8.66699 20.5833 5.41699 17.3333 5.41699 13V6.5L13.0003 3.25Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.75 12.9997L11.9167 15.1663L16.25 10.833" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_10}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_10}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13 22.75C18.3848 22.75 22.75 18.3848 22.75 13C22.75 7.61522 18.3848 3.25 13 3.25C7.61522 3.25 3.25 7.61522 3.25 13C3.25 18.3848 7.61522 22.75 13 22.75Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M8.66699 13L11.917 16.25L17.3337 9.75" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_11}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_11}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10.833 14.0833C11.8455 15.0758 13.2068 15.6317 14.6247 15.6317C16.0425 15.6317 17.4038 15.0758 18.4163 14.0833L20.583 11.9167C21.3653 10.8736 21.7451 9.58329 21.6527 8.28269C21.5603 6.9821 21.0018 5.75849 20.0798 4.83651C19.1579 3.91453 17.9343 3.35606 16.6337 3.26363C15.3331 3.1712 14.0428 3.55102 12.9997 4.33334L11.9163 5.41667" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.1663 11.9166C14.1538 10.9241 12.7925 10.3682 11.3747 10.3682C9.95685 10.3682 8.59555 10.9241 7.58302 11.9166L5.41635 14.0832C4.63402 15.1263 4.25421 16.4166 4.34664 17.7172C4.43907 19.0178 4.99754 20.2414 5.91952 21.1634C6.8415 22.0854 8.06511 22.6438 9.3657 22.7363C10.6663 22.8287 11.9566 22.4489 12.9997 21.6666L14.083 20.5832" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_12}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_12}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M9.75 11.917C11.5449 11.917 13 10.4619 13 8.66699C13 6.87207 11.5449 5.41699 9.75 5.41699C7.95507 5.41699 6.5 6.87207 6.5 8.66699C6.5 10.4619 7.95507 11.917 9.75 11.917Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M3.25 21.667C3.25 19.9431 3.93482 18.2898 5.15381 17.0708C6.37279 15.8518 8.02609 15.167 9.75 15.167C11.4739 15.167 13.1272 15.8518 14.3462 17.0708C15.5652 18.2898 16.25 19.9431 16.25 21.667" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.333 6.5C18.195 6.5 19.0216 6.84241 19.6311 7.4519C20.2406 8.0614 20.583 8.88805 20.583 9.75C20.583 10.612 20.2406 11.4386 19.6311 12.0481C19.0216 12.6576 18.195 13 17.333 13" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M19.4997 21.6663C19.3629 19.9967 18.5867 18.4443 17.333 17.333" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_13}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_13}}</p>
					</div>
									<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon"><svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.33301 21.6663C4.33301 11.9163 11.9163 4.33301 21.6663 4.33301C21.6663 14.083 14.083 21.6663 4.33301 21.6663Z" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M4.33301 21.6663C8.66634 17.333 12.9997 15.1663 17.333 14.083" stroke="#57A232" stroke-width="1.73333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</span>
						<h3 class="fs-emp-tabs__card-title">{{t:tabs_card_title_14}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:tabs_card_text_14}}</p>
					</div>
							</div>
		</div>
	</div>
</section>
FS_PLANTILLA;
	}
}
