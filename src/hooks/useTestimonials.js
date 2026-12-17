import { useEffect, useState } from 'react';
export default function useTestimonials() {
  const [reviews, setReviews] = useState([]);
  useEffect(() => {
    const controller = new AbortController();
    async function refresh() {
      if (document.hidden) return;
      try {
        const base = (import.meta.env.VITE_API_BASE_URL || '').replace(/\/$/, '');
        const response = await fetch(base + '/api/testimonials.php', { cache: 'no-store', signal: controller.signal });
        if (!response.ok) { setReviews([]); return; }
        const data = await response.json();
        if (Array.isArray(data.testimonials)) setReviews(old => JSON.stringify(old) === JSON.stringify(data.testimonials) ? old : data.testimonials);
      } catch { if (!controller.signal.aborted) setReviews([]); }
    }
    refresh();
    const timer = setInterval(refresh, 30000);
    window.addEventListener('focus', refresh);
    return () => { controller.abort(); clearInterval(timer); window.removeEventListener('focus', refresh); };
  }, []);
  return reviews;
}

