// Validación y envío AJAX (REST API) de todos los formularios del sitio (ISE-043 / ISE-045):
// - Estudio de viabilidad (.fs-ev__form)
// - Contacto por perfil: Clientes / Proveedores / Candidatos (.fs-cto-contacto__form)
// - Ficha de proyecto (.fs-pdet-ct__form)
// - Newsletter del footer (.fs-footer__form)
//
// Usa la validación nativa del navegador con mensajes propios debajo del campo (.fs-campo-error) y envía los datos
// por fetch() a /wp-json/isigenere/v1/submit con estado de carga visual (spinner) y banner de confirmación claro.
( () => {
	const forms = document.querySelectorAll( '.fs-ev__form, .fs-cto-contacto__form, .fs-pdet-ct__form, .fs-footer__form' );
	if ( ! forms.length ) return;

	const isEn = /^en\b/i.test( document.documentElement.lang || '' ) || /^\/en(\/|$)/i.test( window.location.pathname );

	const EMAIL = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/;
	const MSG = isEn ? {
		email: 'Invalid email. Example: name@company.com (no accents or spaces).',
		tel: 'Enter a valid phone number: digits only, 9 to 15 digits (you may start with + and country code).',
		checkbox: 'You must accept the Privacy Policy to submit.',
		comunicaciones: 'You must accept receiving our communications to subscribe.',
		select: 'Please select an option from the list.',
		file: 'Please attach your CV in PDF format.',
		vacio: 'Please fill out this field.',
	} : {
		email: 'Correo no válido. Ej.: nombre@empresa.com (sin acentos ni espacios).',
		tel: 'Escribe un teléfono válido: solo números, de 9 a 15 dígitos (puedes empezar con + y el prefijo del país).',
		checkbox: 'Para enviar tienes que aceptar la Política de Privacidad.',
		comunicaciones: 'Para suscribirte tienes que aceptar recibir nuestras comunicaciones.', // newsletter (ISE-045)
		select: 'Elige una opción de la lista.',
		file: 'Adjunta tu CV en PDF.',
		vacio: 'Completa este campo.',
	};

	const revisar = ( el ) => {
		if ( el.type === 'file' && el.validationMessage && ! el.validity.valueMissing ) return; // CV: lo valida contacto.js
		el.setCustomValidity( '' );
		const v = el.value.trim();
		if ( el.validity.valueMissing ) {
			el.setCustomValidity( MSG[ el.type === 'checkbox' ? ( el.name === 'comunicaciones' ? 'comunicaciones' : 'checkbox' ) : el.tagName === 'SELECT' ? 'select' : el.type === 'file' ? 'file' : 'vacio' ] );
		} else if ( el.type === 'email' && v && ! EMAIL.test( v ) ) {
			el.setCustomValidity( MSG.email );
		} else if ( el.type === 'tel' && v ) {
			const digitos = v.replace( /\D/g, '' ).length;
			if ( digitos < 9 || digitos > 15 || ! /^\+?[0-9 ()-]+$/.test( v ) ) el.setCustomValidity( MSG.tel );
		}
	};

	// Aviso debajo del campo: dentro de su envoltorio (label), colgado debajo (CSS en base.css: .fs-con-error)
	let n = 0;
	const envoltorio = ( el ) => el.closest( 'label' ) || el.parentElement;
	const limpiarError = ( el ) => {
		const w = envoltorio( el );
		if ( ! w ) return;
		const msg = w.querySelector( ':scope > .fs-campo-error' );
		if ( msg ) msg.remove();
		w.classList.remove( 'fs-con-error' );
		w.style.removeProperty( '--fs-error-h' );
		el.removeAttribute( 'aria-invalid' );
	};

	const mostrar = ( el ) => {
		if ( el.validity.valid ) {
			limpiarError( el );
			return;
		}
		const w = envoltorio( el );
		let msg = w.querySelector( ':scope > .fs-campo-error' );
		if ( ! msg ) {
			msg = document.createElement( 'span' );
			msg.className = 'fs-campo-error';
			msg.id = 'fs-error-' + ++n;
			w.append( msg );
			el.setAttribute( 'aria-describedby', msg.id );
		}
		msg.textContent = el.validationMessage;
		w.classList.add( 'fs-con-error' );
		w.style.setProperty( '--fs-error-h', msg.offsetHeight + 'px' ); // lugar según las líneas del aviso
		el.setAttribute( 'aria-invalid', 'true' );
	};

	// Identifica qué tipo de formulario es según su clase y atributo data-perfil
	const detectarTipo = ( form ) => {
		if ( form.classList.contains( 'fs-ev__form' ) ) return 'estudio_viabilidad';
		if ( form.classList.contains( 'fs-pdet-ct__form' ) ) return 'ficha_proyecto';
		if ( form.classList.contains( 'fs-footer__form' ) ) return 'newsletter';
		if ( form.classList.contains( 'fs-cto-contacto__form' ) ) {
			return 'contacto_' + ( form.dataset.perfil || 'clientes' );
		}
		return '';
	};

	// Muestra el banner de confirmación o error debajo del botón submit
	const mostrarRespuesta = ( form, ok, texto ) => {
		let box = form.querySelector( '.fs-form-respuesta' );
		if ( ! box ) {
			box = document.createElement( 'div' );
			box.className = 'fs-form-respuesta';
			box.setAttribute( 'role', 'status' );
			box.setAttribute( 'aria-live', 'polite' );
			const btn = form.querySelector( 'button[type="submit"]' );
			if ( btn && btn.parentElement ) {
				btn.insertAdjacentElement( 'afterend', box );
			} else {
				form.appendChild( box );
			}
		}
		box.classList.remove( 'is-ok', 'is-error', 'is-visible' );
		box.classList.add( ok ? 'is-ok' : 'is-error' );

		const iconSvg = ok
			? '<svg class="fs-form-respuesta__icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M6 10.3L8.7 13L14.2 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
			: '<svg class="fs-form-respuesta__icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M10 6v4.5M10 13.8h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';

		box.innerHTML = iconSvg + '<span class="fs-form-respuesta__text"></span>';
		box.querySelector( '.fs-form-respuesta__text' ).textContent = texto;

		requestAnimationFrame( () => box.classList.add( 'is-visible' ) );
	};

	// Mensaje en mobile (ISE-045): la caja crece con el texto
	const mobile = window.matchMedia( '(max-width: 749px)' );
	const crecer = ( ta ) => {
		ta.style.height = '';
		if ( ! mobile.matches ) return;
		const min = ta.offsetHeight;
		ta.style.height = 'auto';
		ta.style.height = Math.max( min, ta.scrollHeight + ( ta.offsetHeight - ta.clientHeight ) ) + 'px';
	};

	forms.forEach( ( form ) => {
		form.noValidate = true;
		const cargadoEn = Date.now(); // Antispam: tiempo mínimo de llenado (fs_t)
		form.querySelectorAll( 'textarea' ).forEach( ( ta ) => {
			if ( ta.defaultValue ) ta.dataset.valorInicial = ta.defaultValue;
			crecer( ta );
			ta.addEventListener( 'input', () => crecer( ta ) );
			mobile.addEventListener( 'change', () => crecer( ta ) );
		} );
		const campos = form.querySelectorAll( 'input:not([type="hidden"]), select, textarea' );
		campos.forEach( ( el ) => {
			if ( el.type === 'tel' ) {
				el.addEventListener( 'input', () => {
					const limpio = el.value.replace( /[^0-9 ()+-]/g, '' ).replace( /(?!^)\+/g, '' );
					if ( limpio !== el.value ) el.value = limpio;
				} );
			}
			if ( el.type === 'email' ) {
				el.addEventListener( 'input', () => { if ( /\s/.test( el.value ) ) el.value = el.value.replace( /\s/g, '' ); } );
			}
			const enVivo = () => {
				if ( form.dataset.estado === 'enviado' ) {
					delete form.dataset.estado;
				}
				el.dataset.tocado = '1';
				revisar( el );
				if ( envoltorio( el ).classList.contains( 'fs-con-error' ) ) mostrar( el );
			};
			el.addEventListener( 'input', enVivo );
			el.addEventListener( 'change', () => {
				enVivo();
				if ( el.tagName === 'SELECT' || el.type === 'checkbox' ) mostrar( el );
			} );
			el.addEventListener( 'blur', () => {
				// Evitar que el blur automático al deshabilitar/resetear tras un envío dispare errores falsos
				if ( form.dataset.estado === 'enviando' || form.dataset.estado === 'enviado' ) return;
				revisar( el );
				if ( el.type !== 'checkbox' && ( el.value.trim() || el.dataset.tocado ) ) mostrar( el );
			} );
			el.addEventListener( 'invalid', () => { revisar( el ); mostrar( el ); } );
			revisar( el );
		} );

		// Antispam: honeypot invisible para humanos (fuera de pantalla, no tabulable, oculto a lectores de pantalla).
		// Se inyecta después de recolectar `campos`, así la validación nunca lo toca.
		if ( ! form.querySelector( '[name="fs_website_hp"]' ) ) {
			const hp = document.createElement( 'div' );
			hp.setAttribute( 'aria-hidden', 'true' );
			hp.style.cssText = 'position:absolute!important;left:-10000px!important;top:auto!important;width:1px!important;height:1px!important;overflow:hidden!important;';
			hp.innerHTML = '<label>Website <input type="text" name="fs_website_hp" value="" tabindex="-1" autocomplete="off"></label>';
			form.appendChild( hp );
		}

		form.addEventListener( 'submit', async ( e ) => {
			e.preventDefault();
			if ( form.dataset.estado === 'enviando' ) return;

			campos.forEach( revisar );
			const malos = [ ...campos ].filter( ( el ) => ! el.validity.valid );
			if ( malos.length ) {
				malos.forEach( mostrar );
				const primero = malos[ 0 ];
				const reducido = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
				( envoltorio( primero ) || primero ).scrollIntoView( { block: 'center', behavior: reducido ? 'auto' : 'smooth' } );
				primero.focus( { preventScroll: true } );
				return;
			}

			const cfg = window.fsFormsConfig || {};
			const endpoint = cfg.endpoint || '/wp-json/isigenere/v1/submit';
			const i18n = cfg.i18n || {};
			const tipo = detectarTipo( form );
			const btn = form.querySelector( 'button[type="submit"]' );
			const txtOriginal = btn ? ( btn.dataset.txtOriginal || btn.textContent.trim() ) : '';
			if ( btn && ! btn.dataset.txtOriginal ) {
				btn.dataset.txtOriginal = txtOriginal;
			}

			// Ocultar mensaje previo si reintenta
			const prevBox = form.querySelector( '.fs-form-respuesta' );
			if ( prevBox ) prevBox.classList.remove( 'is-visible' );

			form.dataset.estado = 'enviando';
			form.classList.add( 'is-sending' );
			form.setAttribute( 'aria-busy', 'true' );

			if ( btn ) {
				btn.disabled = true;
				btn.classList.add( 'is-loading' );
				const txtSending = isEn ? 'Sending...' : ( i18n.sending || 'Enviando...' );
				btn.innerHTML = '<span class="fs-btn-spinner" aria-hidden="true"></span><span class="fs-btn-label">' + txtSending + '</span>';
			}

			const minLoaderWait = new Promise( ( resolve ) => setTimeout( resolve, 650 ) );

			try {
				const fd = new FormData( form );
				fd.append( 'form_type', tipo );
				fd.append( 'page_url', window.location.href );
				fd.append( 'fs_tk', cfg.tk || '' );
				fd.append( 'fs_t', String( Date.now() - cargadoEn ) );

				const [ res ] = await Promise.all( [
					fetch( endpoint, {
						method: 'POST',
						credentials: 'same-origin',
						body: fd,
					} ),
					minLoaderWait,
				] );
				const data = await res.json();

				if ( res.ok && data && data.ok ) {
					form.dataset.estado = 'enviado';
					if ( document.activeElement && form.contains( document.activeElement ) ) {
						document.activeElement.blur();
					}
					form.reset();
					// Limpiar todos los avisos de validación sin disparar rojos sobre campos recién vaciados
					campos.forEach( ( el ) => {
						delete el.dataset.tocado;
						el.setCustomValidity( '' );
						limpiarError( el );
						revisar( el );
					} );
					form.querySelectorAll( 'textarea' ).forEach( crecer );

					// Restaurar etiqueta visual del input file en Candidatos
					const lblArchivo = form.querySelector( '.fs-cto-contacto__archivo-texto' );
					if ( lblArchivo && lblArchivo.dataset.vacio ) {
						lblArchivo.textContent = lblArchivo.dataset.vacio;
						lblArchivo.closest( 'label' ).classList.remove( 'has-file' );
					}

					const msgOkEs = {
						estudio_viabilidad: i18n.ok_ev || 'Hemos recibido tu solicitud de Estudio de Viabilidad. Nuestro equipo de ingeniería te responderá en menos de 48 horas.',
						contacto_clientes: i18n.ok_cto || 'Hemos recibido tu mensaje correctamente. Contactaremos contigo a la mayor brevedad.',
						contacto_proveedores: i18n.ok_cto || 'Hemos recibido tu mensaje correctamente. Contactaremos contigo a la mayor brevedad.',
						contacto_candidatos: i18n.ok_cand || 'Hemos recibido tu candidatura y tu CV correctamente. Muchas gracias por tu interés en Isigenere.',
						ficha_proyecto: i18n.ok_pdet || 'Hemos recibido tu consulta sobre este proyecto. Contactaremos contigo antes de 48 horas.',
						newsletter: i18n.ok_nl || 'Suscripción confirmada. Gracias por unirte a nuestro ecosistema de conocimiento.',
					};
					const msgOkEn = {
						estudio_viabilidad: 'We have received your Feasibility Study request. Our engineering team will reply within 48 hours.',
						contacto_clientes: 'We have received your message. We will contact you shortly.',
						contacto_proveedores: 'We have received your message. We will contact you shortly.',
						contacto_candidatos: 'We have received your application and CV. Thank you for your interest in Isigenere.',
						ficha_proyecto: 'We have received your inquiry about this project. We will contact you within 48 hours.',
						newsletter: 'Subscription confirmed. Thank you for joining our knowledge ecosystem.',
					};
					const msgOk = ( isEn ? msgOkEn[ tipo ] : msgOkEs[ tipo ] ) || ( isEn ? 'We have received your request.' : 'Hemos recibido tu solicitud correctamente.' );

					if ( btn ) {
						btn.classList.remove( 'is-loading' );
						btn.classList.add( 'is-sent' );
						const txtSent = isEn ? 'Sent successfully' : 'Enviado correctamente';
						btn.innerHTML = '<span class="fs-btn-check" aria-hidden="true">✓</span><span class="fs-btn-label">' + txtSent + '</span>';
						setTimeout( () => {
							if ( ! btn ) return;
							btn.disabled = false;
							btn.classList.remove( 'is-sent' );
							btn.textContent = txtOriginal;
						}, 3200 );
					}

					mostrarRespuesta( form, true, msgOk );
				} else {
					form.dataset.estado = 'error';
					if ( btn ) {
						btn.disabled = false;
						btn.classList.remove( 'is-loading' );
						btn.textContent = txtOriginal;
					}
					mostrarRespuesta( form, false, ( data && data.message ) || ( isEn ? 'Could not complete submission. Please try again.' : ( i18n.err_gen || 'Error al enviar el formulario.' ) ) );
				}
			} catch ( err ) {
				form.dataset.estado = 'error';
				if ( btn ) {
					btn.disabled = false;
					btn.classList.remove( 'is-loading' );
					btn.textContent = txtOriginal;
				}
				mostrarRespuesta( form, false, isEn ? 'Connection error. Please try again.' : ( i18n.err_gen || 'Error de conexión. Inténtalo de nuevo.' ) );
			} finally {
				form.classList.remove( 'is-sending' );
				form.removeAttribute( 'aria-busy' );
			}
		} );
	} );
} )();
