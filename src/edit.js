import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import PresetPanel from './inspector/PresetPanel';
import MotionPanel from './inspector/MotionPanel';

export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps({
    className: 'sf-anim sf-anim--editor',
  });

  const allowedBlocks = useSelect((select) => {
    const types = select('core/blocks')?.getBlockTypes?.() || [];
    return types.map((t) => t.name).filter((name) => name !== 'sf/animation');
  }, []);

  return (
    <>
      <InspectorControls>
        <PresetPanel attributes={attributes} setAttributes={setAttributes} />
        <MotionPanel attributes={attributes} setAttributes={setAttributes} />
      </InspectorControls>

      <div {...blockProps}>
        <InnerBlocks allowedBlocks={allowedBlocks} />
      </div>
    </>
  );
}
