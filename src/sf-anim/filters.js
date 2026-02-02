const isEligibleBlock = (name) => {
  if (!name) return false;
  if (name === 'sf/animation') return false;
  if (name === 'core/block') return false;
  return true;
};

export const addSfAnimAttributes = (settings, name) => {
  if (!isEligibleBlock(name)) return settings;

  return {
    ...settings,
    attributes: {
      ...settings.attributes,
      sfAnim: {
        type: 'object',
        default: {
          enabled: false,
          preset: 'move',
          useGlobal: true,
          direction: undefined,
          distance: undefined,
          duration: undefined,
          delay: undefined,
          once: undefined
        }
      }
    }
  };
};

export const addSfAnimExtraProps = (extraProps, blockType, attributes) => {
  if (!isEligibleBlock(blockType?.name)) return extraProps;

  const cfg = attributes?.sfAnim;
  if (!cfg || !cfg.enabled) return extraProps;

  const next = { ...extraProps };

  const existing = typeof next.className === 'string' ? next.className.trim() : '';
  next.className = existing ? `${existing} sf-anim` : 'sf-anim';

  next['data-sf-anim-preset'] = cfg.preset || 'move';

  if (cfg.useGlobal === false) {
    if (cfg.direction) next['data-sf-anim-direction'] = cfg.direction;
    if (typeof cfg.distance === 'number') next['data-sf-anim-distance'] = String(cfg.distance);
    if (typeof cfg.duration === 'number') next['data-sf-anim-duration'] = String(cfg.duration);
    if (typeof cfg.delay === 'number') next['data-sf-anim-delay'] = String(cfg.delay);
    if (typeof cfg.once === 'boolean') next['data-sf-anim-once'] = cfg.once ? '1' : '0';
  }

  return next;
};
