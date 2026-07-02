const _ = require('lodash');
const plugin = require('tailwindcss/plugin');

module.exports = {
	content: [
		'./theme/**/*.php',
		'./src/**/*.js',
		'./src/**/*.scss',
		'./src/**/*.styl',
	],
	theme: {
		extend: {
			aspectRatio: {},
			borderWidth: {},
			borderRadius: {},
			colors: {
				beige: "#F8F6F2",
				black: "#35322C",
				white: "#F8F6F2"
			},
			backgroundImage: {},
			fontFamily: {},
			fontSize: {},
			screens: {},
			spacing: {},
			zIndex: {
				1: '1',
				2: '2',
				3: '3',
				4: '4',
			},
		},
	},
	variants: {},
	corePlugins: {
		container: false,
	},
	plugins: [],
};
