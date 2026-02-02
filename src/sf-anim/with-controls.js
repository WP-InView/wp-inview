import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, SelectControl, RangeControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';

const eligible = (name) => name && name !== 'sf/animation' && name !== 'core/block';

const getDefaultCfg = () => ({
  enabled: false,
  preset: 'move',
  useGlobal: true,
  direction: undefined,
  distance: undefined,
  duration: undefined,
  delay: undefined,
  once: undefined
});

const ToggleRow = ({ checked, onChange }) => (
  <div style={{ display: 'flex', justifyContent: 'space-between', gap: 12, alignItems: 'center' }}>
    <div style={{ fontWeight: 600 }}>Enable animation</div>
    <ToggleControl checked={checked} onChange={onChange} />
  </div>
);

const withSfAnimationControls = createHigherOrderComponent((BlockEdit) => {
  return (props) => {
    const { name, attributes, setAttributes, isSelected, clientId } = props;

    const insideSfWrapper = useSelect((select) => {
      const editor = select('core/block-editor');
      if (!editor || !clientId) return false;

      const parents = editor.getBlockParents(clientId) || [];
      for (const parentId of parents) {
        const parent = editor.getBlock(parentId);
        if (parent?.name === 'sf/animation') return true;
      }
      return false;
    }, [clientId]);

    const sfAnim = attributes.sfAnim || getDefaultCfg();

    useEffect(() => {
      if (!insideSfWrapper) return;
      if (sfAnim?.enabled) {
        setAttributes({ sfAnim: { ...getDefaultCfg(), enabled: false } });
      }
    }, [insideSfWrapper]);

    if (!isSelected || !eligible(name)) {
      return <BlockEdit {...props} />;
    }

    if (insideSfWrapper) {
      return <BlockEdit {...props} />;
    }

    const setSfAnim = (patch) => setAttributes({ sfAnim: { ...sfAnim, ...patch } });

    return (
      <>
        <BlockEdit {...props} />

        <InspectorControls>
          <PanelBody title="SF Animation" initialOpen={false}>
            <ToggleRow
              checked={!!sfAnim.enabled}
              onChange={(v) => setSfAnim({ enabled: !!v })}
            />

            {!!sfAnim.enabled && (
              <>
                <div style={{ height: 10 }} />

                <SelectControl
                  label="Preset"
                  value={sfAnim.preset || 'move'}
                  options={[{ label: 'Move', value: 'move' }]}
                  onChange={(v) => setSfAnim({ preset: v })}
                />

                <ToggleControl
                  label="Use global preset defaults"
                  checked={sfAnim.useGlobal !== false}
                  onChange={(v) => setSfAnim({ useGlobal: !!v })}
                />

                {sfAnim.useGlobal === false && (
                  <>
                    <SelectControl
                      label="Direction"
                      value={sfAnim.direction || 'up'}
                      options={[
                        { label: 'Up', value: 'up' },
                        { label: 'Down', value: 'down' },
                        { label: 'Left', value: 'left' },
                        { label: 'Right', value: 'right' }
                      ]}
                      onChange={(v) => setSfAnim({ direction: v })}
                    />

                    <RangeControl
                      label="Distance (px)"
                      min={0}
                      max={160}
                      value={typeof sfAnim.distance === 'number' ? sfAnim.distance : 24}
                      onChange={(v) => setSfAnim({ distance: v })}
                    />

                    <RangeControl
                      label="Duration (ms)"
                      min={100}
                      max={2000}
                      step={10}
                      value={typeof sfAnim.duration === 'number' ? sfAnim.duration : 650}
                      onChange={(v) => setSfAnim({ duration: v })}
                    />

                    <RangeControl
                      label="Delay (ms)"
                      min={0}
                      max={2000}
                      step={10}
                      value={typeof sfAnim.delay === 'number' ? sfAnim.delay : 0}
                      onChange={(v) => setSfAnim({ delay: v })}
                    />

                    <ToggleControl
                      label="Animate once"
                      checked={typeof sfAnim.once === 'boolean' ? sfAnim.once : true}
                      onChange={(v) => setSfAnim({ once: !!v })}
                    />
                  </>
                )}
              </>
            )}
          </PanelBody>
        </InspectorControls>
      </>
    );
  };
}, 'withSfAnimationControls');

export default withSfAnimationControls;
