import { select, dispatch, subscribe } from '@wordpress/data';

const WRAPPER = 'sf/animation';

const flattenBlocks = (blocks, parentChain = []) => {
  const out = [];

  for (const block of blocks) {
    const chain = [...parentChain, block];
    out.push({ block, chain });

    if (block.innerBlocks && block.innerBlocks.length) {
      out.push(...flattenBlocks(block.innerBlocks, chain));
    }
  }

  return out;
};

const isNestedSfWrapper = (chain) => {
  const names = chain.map((b) => b.name);
  const count = names.filter((n) => n === WRAPPER).length;
  return count >= 2;
};

const unwrapBlock = (clientId, innerBlocks) => {
  const editor = dispatch('core/block-editor');

  // Replace the wrapper with its inner blocks.
  // If it had no inner blocks, remove it completely.
  editor.replaceBlocks(clientId, innerBlocks && innerBlocks.length ? innerBlocks : []);
};

let running = false;

export const registerSfAnimNestingGuard = () => {
  subscribe(() => {
    if (running) return;

    const editorSel = select('core/block-editor');
    if (!editorSel) return;

    // Only run in editor context
    const postId = editorSel.getCurrentPostId?.();
    if (!postId) return;

    const blocks = editorSel.getBlocks();
    if (!blocks || !blocks.length) return;

    const flat = flattenBlocks(blocks);

    const nested = flat.filter(({ chain }) => isNestedSfWrapper(chain));
    if (!nested.length) return;

    running = true;

    try {
      for (const { block, chain } of nested) {
        // We only want to unwrap the inner wrapper, not the outer.
        // In the chain, the last block is the current block.
        if (block.name !== WRAPPER) continue;

        // If this wrapper has a wrapper parent in its chain, unwrap it.
        const hasWrapperParent = chain.slice(0, -1).some((b) => b.name === WRAPPER);
        if (!hasWrapperParent) continue;

        unwrapBlock(block.clientId, block.innerBlocks);
      }

      // Optional editor notice, once per action batch
      const notices = dispatch('core/notices');
      notices.createNotice(
        'warning',
        'SF Animation nesting is disabled in beta. Nested wrappers were unwrapped automatically.',
        { isDismissible: true }
      );
    } finally {
      running = false;
    }
  });
};
