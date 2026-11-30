// "Obtener un estudio gratis" (header y menú mobile): si la página tiene el formulario de estudio, va a él sin recargar;
// si no, queda el href del header (el formulario de la Home).
( () => {
	if ( ! document.getElementById( 'estudio-viabilidad' ) ) return;
	document.querySelectorAll( 'a[data-estudio]' ).forEach( ( a ) => { a.href = '#estudio-viabilidad'; } );
} )();
