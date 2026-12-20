// Musi być zgodne z WP_InView_BlockAttributes::EXCLUDED_BLOCKS (includes/BlockAttributes.php).
const isEligibleBlock = (name) => {
	if (!name) return false;
	if (name === "core/block") return false;
	return true;
};

/**
 * Definicja atrybutu `wpInView` ({ type, default }).
 *
 * Jedno źródło prawdy: WP_InView_Schema::BLOCK_ATTRIBUTE w PHP, przekazane do edytora
 * jako WP_INVIEW_GLOBALS.blockAttribute. Ten sam atrybut PHP rejestruje po stronie
 * serwera (potrzebny dla /wp/v2/block-renderer). Ten filtr zostaje dla bloków
 * zarejestrowanych tylko w JS. Awaryjnie, bez globali, używa definicji serwerowej bloku.
 */
const getAttributeDefinition = (settings) => {
	const definition = window?.WP_INVIEW_GLOBALS?.blockAttribute || settings?.attributes?.wpInView;

	if (!definition || typeof definition !== "object") return null;

	// Osobna kopia dla każdego typu bloku (tak jak wcześniej literał w tym pliku).
	return {
		...definition,
		default: { ...(definition.default || {}) },
	};
};

export const addAttributes = (settings, name) => {
	if (!isEligibleBlock(name)) return settings;

	const definition = getAttributeDefinition(settings);
	if (!definition) return settings;

	return {
		...settings,
		attributes: {
			...settings.attributes,
			wpInView: definition,
		},
	};
};

// passthrough, bo injection robimy po stronie PHP
export const passthroughExtraProps = (extraProps) => extraProps;
