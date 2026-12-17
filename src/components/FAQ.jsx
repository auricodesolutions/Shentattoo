import './FAQ.css';
import React from 'react';
import Arrow from './Arrow';

export default function FAQ() {
  return (
    <section className="faq section" id="faq" aria-labelledby="faq-heading">
        <div className="faq-intro reveal"><p className="eyebrow">A LITTLE CLARITY BEFORE THE INK</p><h2 id="faq-heading">Good questions.<br/><em>Honest answers.</em></h2><p>Planning your first piece or your next piercing? Here’s a place to start.</p><a className="text-link dark-link" href="https://wa.me/94769969918" target="_blank" rel="noopener noreferrer">Ask us on WhatsApp <Arrow/></a></div>
        <div className="faq-list reveal">{[
          ['How do I book a session?', 'Use Book a session or message us on WhatsApp with your idea, preferred placement, approximate size, and a date that suits you. The studio will discuss availability and confirm your appointment directly.'],
          ['Can I bring my own tattoo idea?', 'Yes. Share your references and tell us what you like about them. We can discuss how to turn your inspiration into a design that suits you and your chosen placement.'],
          ['How much will my tattoo or piercing cost?', 'Pricing depends on the design, size, placement, and details of the service. Contact the studio with your idea so we can discuss an estimate before you book.'],
          ['Do you offer cover-up consultations?', 'Yes. Send a clear photo of your existing tattoo and any ideas you have for the new design. We’ll discuss the possibilities with you before deciding on the next step.'],
          ['What should I know before getting a piercing?', 'Contact us to discuss your preferred placement, available jewellery, and the appointment process. Ask any questions you have before booking so you know what to expect.'],
          ['Will I receive aftercare guidance?', 'We’ll walk you through caring for your tattoo or piercing after your session. If you have questions about the instructions, get in touch with the studio.'],
        ].map(([question, answer], i) => <details className="faq-item" key={question}><summary><span>{question}</span><span className="faq-toggle" aria-hidden="true"/></summary><div className="faq-answer"><p>{answer}</p></div></details>)}</div>
      </section>
  );
}
