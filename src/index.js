import { registerBlockType } from '@wordpress/blocks';
import { registerSfAnimExtensions } from './sf-anim';
import { registerSfAnimInsertGuards } from './sf-anim/guard-insert';
import { registerSfAnimNestingGuard } from './sf-anim/guard-nesting';
import metadata from '../blocks/animation/block.json';
import Edit from './edit';
import Save from './save';

registerBlockType(metadata.name, {
  ...metadata,
  edit: Edit,
  save: Save,
});

registerSfAnimExtensions();
registerSfAnimInsertGuards();
registerSfAnimNestingGuard();