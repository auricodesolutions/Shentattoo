import './ReviewForm.css';
import React, { useEffect, useRef, useState } from 'react';
import Arrow from './Arrow';

export default function ReviewForm() {
  const sectionRef = useRef(null);
  useEffect(() => {
    const navigate = () => {
      if (window.location.hash !== '#write-review') return;
      requestAnimationFrame(() => {
        sectionRef.current?.scrollIntoView({ block: 'start', behavior: 'instant' });
        sectionRef.current?.querySelector('h2')?.focus({ preventScroll: true });
      });
    };
    navigate();
    window.addEventListener('hashchange', navigate);
    return () => window.removeEventListener('hashchange', navigate);
  }, []);
  const [status, setStatus] = useState('');
  const [sending, setSending] = useState(false);
  const [rating, setRating] = useState(0);
  async function submit(event) {
    event.preventDefault();
    if (sending) return;
    const form = event.currentTarget;
    setSending(true); setStatus('');
    try {
      const base = (import.meta.env.VITE_API_BASE_URL || '').replace(/\/$/, '');
      const response = await fetch(`${base}/api/review_submit.php`, { method: 'POST', body: new FormData(form) });
      if (!response.ok || (await response.text()).trim() !== 'OK') throw new Error('submission');
      setStatus('Thank you! Your review has been submitted for studio approval.');
      form.reset(); setRating(0);
    } catch {
      setStatus('Your review could not be submitted. Please try again later. Your text is still here.');
    } finally { setSending(false); }
  }
  return <section ref={sectionRef} id="write-review" className="write-review" aria-labelledby="write-review-heading"><p className="eyebrow">YOUR STORY MATTERS</p><h2 id="write-review-heading" tabIndex={-1}>Share your <em>experience.</em></h2><p>Visited us for a tattoo or piercing? We’d love to hear how it went.</p><form onSubmit={submit}><div className="review-form-row"><label>Your name<input name="name" required maxLength="100" autoComplete="name" placeholder="Your name"/></label><fieldset className="star-rating"><legend>Your rating</legend><div className="star-rating-options">{[1,2,3,4,5].map(n => <label key={n} className="star-rating-choice"><input type="radio" name="rating" value={n} required checked={rating === n} onChange={() => setRating(n)} aria-label={`${n} ${n === 1 ? 'star' : 'stars'}`}/><span className={n <= rating ? 'selected' : ''} aria-hidden="true">★</span></label>)}</div><span className="rating-hint" aria-live="polite">{rating ? `${rating} out of 5 stars` : 'Choose your rating'}</span></fieldset></div><label>Your review<textarea name="text" required minLength="10" maxLength="4000" rows="5" placeholder="Tell us about your visit…"/></label><p className="review-form-note">Reviews are checked by the studio before appearing publicly.</p><button className="text-link dark-link" type="submit" disabled={sending}>{sending ? 'Submitting…' : 'Submit your review'} <Arrow/></button><p className="review-form-status" role="status">{status}</p></form></section>;
}