const toolbox = require( '@trafficflowhq/trafficflow-dev-toolbox/stylelint' );

module.exports = {
	...toolbox,
	overrides: [
		{
			files: [ 'assets/css/admin.css', 'assets/css/frontend.css' ],
			rules: {
				'color-hex-length': null,
				'no-descending-specificity': null,
				'selector-class-pattern': null,
				'selector-id-pattern': null,
				'selector-pseudo-element-colon-notation': null,
			},
		},
	],
};
