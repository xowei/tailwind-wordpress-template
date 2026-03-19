/** @type {import('tailwindcss').Config} */
module.exports = {
	content: [
		'./*.php',
		'./**/*.php', // All PHP files in subdirectories.
		'./template-parts/**/*.php', // Explicitly include template-parts.
		'./assets/js/*.js',
		'./functions.php',
		'./utils/classnames.php',
	],
	theme: {
		extend: {
			colors: {
				primary: {
					50: '#f2f2f2',
					100: '#d9d9d9',
					200: '#bfbfbf',
					300: '#a6a6a6',
					400: '#8c8c8c',
					500: '#737373',
					600: '#595959',
					700: '#404040',
					800: '#262626',
					900: '#0d0d0d',
				},
				secondary: {
					50: '#f2f2f2',
					100: '#d9d9d9',
					200: '#bfbfbf',
					300: '#a6a6a6',
					400: '#8c8c8c',
					500: '#737373',
					600: '#595959',
					700: '#404040',
					800: '#262626',
					900: '#0d0d0d',
				},
				event: {
					50: '#E9F4F6',
					100: '#C0DEEF',
					200: '#9DC9DF',
					300: '#79B6D1',
					400: '#469CBD',
					500: '#3C84A9',
					600: '#2C6085',
					700: '#1C4060',
					800: '#08213B',
					900: '#00081A',
				}
			},
			backgroundImage: {
				'gradient-golden': 'linear-gradient(to right, #F8E99F, #CFAC61)',
			},
			textShadow: {
				sm: '0 1px 2px rgba(0,0,0,0.5)',
				DEFAULT: '0 2px 4px rgba(0,0,0,0.5)',
				lg: '0 2px 4px rgba(0,0,0,0.6), 0 4px 8px rgba(0,0,0,0.4)',
				xl: '0 4px 8px rgba(0,0,0,0.6), 0 8px 16px rgba(0,0,0,0.4)',
			},
		},
	},
	plugins: [
		function ({ matchUtilities, theme }) {
			matchUtilities(
				{
					'text-shadow': (value) => ({ textShadow: value }),
				},
				{ values: theme('textShadow') }
			);
		},
	],
	safelist: [
		'border-b',
		'last:border-b-0',
		'lg:border-b-0',
		'border-white',
		'group',
		'relative',
		'text-sm',
		'bg-secondary-300/20',
		'lg:bg-secondary-50',
		'text-gray-900',
		'lg:text-left',
		'overflow-hidden',
		'px-2',
		'lg:pb-1',
		'block',
		'px-4',
		'py-1',
		'lg:py-2',
		'lg:hover:bg-secondary-50',
		'hover:text-primary-700',
		'hover:font-bold',
		'lg:px-6',
		'lg:inline',
		'lg:gap-2',
		'flex-col',
		'lg:flex-row',
		'lg:items-center',
		'justify-center',
		'footer-icon',
		'text-xl',
		'bg-primary-700',
	],
}
