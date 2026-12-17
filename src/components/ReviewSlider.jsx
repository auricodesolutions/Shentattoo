import './ReviewSlider.css';
import React, { useEffect, useRef, useState } from 'react';
import { clientReviews, sampleReviews } from '../data/reviews';
import ReviewIcon from './ReviewIcon';
import useTestimonials from '../hooks/useTestimonials';

export default function ReviewSlider() {
  const reviews = useTestimonials(); const [expanded, setExpanded] = useState({});
  const [page, setPage] = useState(0);
  const [size, setSize] = useState(innerWidth <= 760 ? 1 : 3);
  const track = useRef(null);
  const [selectedReview, setSelectedReview] = useState(null);
  const [paused, setPaused] = useState(false);
  const [hovered, setHovered] = useState(false);
  useEffect(() => {
    const resize = () => setSize(innerWidth <= 760 ? 1 : 3);
    addEventListener('resize', resize);
    return () => removeEventListener('resize', resize);
  }, []);
  const pages = Math.ceil(reviews.length / size);
  useEffect(() => { setPage(0); track.current?.scrollTo({left:0}); }, [size, reviews.length]);
  useEffect(() => {
    if (paused || hovered || pages < 2 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const timer = setInterval(() => {
      if (document.hidden || !track.current) return;
      const rect = track.current.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > innerHeight) return;
      const next = (Math.round(track.current.scrollLeft / track.current.clientWidth) + 1) % pages;
      track.current.scrollTo({left: next * track.current.clientWidth, behavior:'smooth'});
    }, 6500);
    return () => clearInterval(timer);
  }, [paused, hovered, pages]);
  function go(next) {
    const target = Math.max(0, Math.min(pages - 1, next));
    setPage(target);
    track.current?.scrollTo({ left: target * track.current.clientWidth, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
  }
  return <div className="home-review-slider" onMouseEnter={() => setHovered(true)} onMouseLeave={() => setHovered(false)} onFocusCapture={() => setPaused(true)}><div className="review-slider-track" ref={track} onScroll={e => setPage(Math.round(e.currentTarget.scrollLeft / e.currentTarget.clientWidth))}>{Array.from({length: pages}, (_, group) => <div className="review-bubbles review-slide" key={group}>{reviews.slice(group*size,group*size+size).map(review => <figure className="review-bubble-item" key={review.name+review.text}><blockquote className={expanded[review.id || review.name] ? 'review-bubble is-expanded' : 'review-bubble'}><span className="review-quote" aria-hidden="true">“</span><p className="review-excerpt">{review.text.length > 190 && !expanded[review.id || review.name] ? review.text.slice(0,190).replace(/\s+\S*$/, '') + '…' : review.text}</p>{review.text.length > 190 && <button className="review-read-more" onClick={() => { setPaused(true); setExpanded(old => ({...old, [review.id || review.name]: !old[review.id || review.name]})); }} aria-expanded={!!expanded[review.id || review.name]}>{expanded[review.id || review.name] ? 'Read less' : 'Read more'}</button>}</blockquote><figcaption><span className="review-avatar" aria-hidden="true"><ReviewIcon/></span><span>{review.name}<small>{review.sample ? 'SAMPLE REVIEW · DRAFT COPY' : <><span className="client-review-stars" aria-label={`${review.rating} out of 5 stars`}>{'★'.repeat(review.rating)}{'☆'.repeat(5-review.rating)}</span> · <time dateTime={review.iso}>{review.date}</time></>}</small></span></figcaption></figure>)}</div>)}</div></div>;
}

