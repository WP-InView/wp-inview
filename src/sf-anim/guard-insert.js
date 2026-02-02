import { addFilter } from '@wordpress/hooks';
import { select } from '@wordpress/data';

const isInsideSfWrapper = (clientId) => {
  const editor = select('core/block-editor');
  if (!editor || !clientId) return false;

  const parents = editor.getBlockParents(clientId) || [];
  for (const pid of parents) {
    const p = editor.getBlock(pid);
    if (p?.name === 'sf/animation') return true;
  }
  return false;
};

export const registerSfAnimInsertGuards = () => {
  // WP has changed naming over time, so we register both.
  const handler = (canInsert, blockType, rootClientId) => {
    if (!blockType?.name) return canInsert;

    // Block inserting sf/animation inside sf/animation at any depth
    if (blockType.name === 'sf/animation' && isInsideSfWrapper(rootClientId)) {
      return false;
    }
    return canInsert;
  };

  addFilter('blockEditor.canInsertBlockType', 'sf-anim/guard-insert', handler);
  addFilter('blockEditor.__experimentalCanInsertBlockType', 'sf-anim/guard-insert-exp', handler);
};
