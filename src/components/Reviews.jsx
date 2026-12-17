import './Reviews.css';
import React from 'react';
import Arrow from './Arrow';
import ReviewSlider from './ReviewSlider';

export default function Reviews() {
  return (
    <section className="client-reviews section" id="reviews" aria-labelledby="reviews-heading">
        <div className="reviews-heading reveal"><p className="eyebrow">THE STORIES BEHIND THE INK</p><h2 id="reviews-heading">Client testimonials<br/><em>& reviews.</em></h2><p>A place for the experiences our clients share.</p></div>
        <ReviewSlider/>
        <div className="reviews-page-link reveal"><a className="text-link dark-link" href="/reviews/">View all reviews <Arrow/></a><a className="text-link dark-link" href="/reviews/#write-review">Write a review <Arrow/></a></div>
      </section>
  );
}
