import usePageMotion from '../hooks/usePageMotion';
import './ReviewsPage.css';
import React, { useEffect } from 'react';
import { clientReviews } from '../data/reviews';
import ReviewIcon from '../components/ReviewIcon';
import ReviewForm from '../components/ReviewForm';
import useTestimonials from '../hooks/useTestimonials';

export default function ReviewsPage() {
  usePageMotion(); const reviews = useTestimonials();
  
  return <main className="all-reviews-page"><header className="all-reviews-heading"><p className="eyebrow">THE STORIES BEHIND THE INK</p><h1>Client experiences.<br/><em>In their own words.</em></h1><p>Read the feedback shared by our tattoo and piercing clients.</p></header><div className="all-reviews-list">{reviews.map(review => <article className="full-review" key={review.name}><header><span className="review-avatar"><ReviewIcon/></span><div><h2>{review.name}</h2><time dateTime={review.iso}>{review.date}</time></div><span className="client-review-stars" aria-label={`${review.rating} out of 5 stars`}>{'★'.repeat(review.rating)}{'☆'.repeat(5-review.rating)}</span></header><blockquote>{review.text}</blockquote></article>)}</div><ReviewForm/></main>;
}
