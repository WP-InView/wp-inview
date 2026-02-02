import { addFilter } from '@wordpress/hooks';
import withSfAnimationControls from './with-controls';
import { addSfAnimAttributes, addSfAnimExtraProps } from './filters';

export const registerSfAnimExtensions = () => {
  addFilter(
    'blocks.registerBlockType',
    'sf-anim/add-attributes',
    addSfAnimAttributes
  );

  addFilter(
    'editor.BlockEdit',
    'sf-anim/with-controls',
    withSfAnimationControls
  );

  addFilter(
    'blocks.getSaveContent.extraProps',
    'sf-anim/add-extra-props',
    addSfAnimExtraProps
  );
};
