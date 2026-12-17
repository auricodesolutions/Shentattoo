import React, { useEffect, useRef, useState } from 'react';
import './TypingText.css';

export default function TypingText({ children }) {
  const ref = useRef(null);
  const [count, setCount] = useState(children.length);
  useEffect(() => {
    const preference = matchMedia('(prefers-reduced-motion: reduce)');
    let frame;
    const stop = () => cancelAnimationFrame(frame);
    const observer = new IntersectionObserver(([entry]) => {
      stop();
      if (preference.matches) { setCount(children.length); return; }
      if (!entry.isIntersecting) { setCount(0); return; }
      const start = performance.now();
      const duration = Math.min(4500, children.length * 12);
      const tick = time => {
        const next = Math.min(children.length, Math.floor((time - start) / duration * children.length));
        setCount(next);
        if (next < children.length) frame = requestAnimationFrame(tick);
      };
      frame = requestAnimationFrame(tick);
    }, { threshold: .25 });
    observer.observe(ref.current);
    const change = () => { stop(); setCount(children.length); };
    preference.addEventListener('change', change);
    return () => { stop(); observer.disconnect(); preference.removeEventListener('change', change); };
  }, [children]);
  return <p ref={ref} className="typing-paragraph"><span className="typing-accessible">{children}</span><span aria-hidden="true"><span>{children.slice(0,count)}</span><span className="typing-unwritten">{children.slice(count)}</span></span></p>;
}
