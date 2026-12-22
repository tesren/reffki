// Los textos que escribe el JavaScript, según el idioma de la página (<html lang>).
const TEXTOS = {
	es: {
		pausar: 'Pausar', reproducir: 'Reproducir', silenciar: 'Silenciar', sonido: 'Activar sonido', pantalla: 'Pantalla completa', salir: 'Salir de pantalla completa',
		gracias: (nombre) => `¡Gracias, ${nombre}! Te escribimos muy pronto.`, otro: 'Enviar otro', enviando: 'Enviando', copiado: 'copiado!', correoCopiado: 'Correo copiado',
	},
	en: {
		pausar: 'Pause', reproducir: 'Play', silenciar: 'Mute', sonido: 'Unmute', pantalla: 'Fullscreen', salir: 'Exit fullscreen',
		gracias: (nombre) => `Thanks, ${nombre}! We'll be in touch soon.`, otro: 'Send another', enviando: 'Sending', copiado: 'copied!', correoCopiado: 'Email address copied',
	},
};

export const T = TEXTOS[document.documentElement.lang.startsWith('en') ? 'en' : 'es'];
