import { useEffect } from 'react';
import Lenis from 'lenis';

export default function SmoothScroll() {
  useEffect(() => {
    const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
    let scroll;
    const configure = () => {
      scroll?.destroy();
      scroll = preference.matches ? null : new Lenis({
        autoRaf: true,
        duration: 1.15,
        smoothWheel: true,
        syncTouch: false,
        allowNestedScroll: true,
        anchors: { offset: -90 },
        prevent: node => Boolean(node.closest?.('dialog, .review-slider-track, [data-lenis-prevent]')) || document.body.style.overflow === 'hidden',
      });
    };
    configure();
    preference.addEventListener('change', configure);
    return () => {
      preference.removeEventListener('change', configure);
      scroll?.destroy();
    };
  }, []);
  return null;
}
