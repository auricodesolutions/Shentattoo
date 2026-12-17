import './About.css';
import React from 'react';
import { asset } from '../data/studio';
import Arrow from './Arrow';
import TypingText from './TypingText';

export default function About() {
  return (
    <section className="our-story" id="studio" aria-labelledby="story-heading">
        <img className="story-background" src={window.studioAbout || asset('about/owner.jpg.webp')} alt="Shen tattoo artist working on a tattoo" loading="lazy"/>
        <div className="story-overlay"/>
        <div className="story-content reveal">
          <p className="eyebrow">ABOUT SHEN TATTOO STUDIO</p>
          <h2 id="story-heading">OUR STORY</h2>
          <TypingText>Some stories deserve more than words. At Shen Tattoo Studio in Panadura, we turn the things that matter to you into art you carry with you. Every tattoo begins with your story and a shared passion for personal expression.</TypingText>
          <TypingText>From a first small tattoo to a piece you’ve imagined for years, it starts with a conversation. We listen, explore your ideas, and work with you on the style, placement, and details that make it your own.</TypingText>
          <TypingText>Our approach is personal, from the first sketch to the finished piece. Whether you’re drawn to delicate lines or bold designs, we invite you to create something meaningful with us.</TypingText>
          <p className="story-welcome">Your story. Our ink. Forever art.</p>
          <a className="text-link" href="#contact">Get in touch <Arrow/></a>
        </div>
      </section>
  );
}
