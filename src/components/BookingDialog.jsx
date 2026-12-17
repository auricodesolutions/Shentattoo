import './BookingDialog.css';
import React from 'react';
import Arrow from './Arrow';

export default function BookingDialog({ dialogRef, onClose, onSubmit }) {
  return (
    <dialog className="booking-dialog" ref={dialogRef} onCancel={() => onClose()} onClick={e => { if (e.target === dialogRef.current) onClose(); }}><button className="close" onClick={() => onClose()} aria-label="Close booking form">×</button><p className="eyebrow">LET’S CREATE SOMETHING PERSONAL</p><h2>Your story starts <em>here.</em></h2><p>Tell us a little about your idea. Continue to WhatsApp to send your request and discuss availability with the studio.</p><form onSubmit={onSubmit}><label>Your name<input name="name" autoComplete="name" required maxLength="100" placeholder="What should we call you?"/></label><div className="form-row"><label>Service<select name="service"><option>Tattoo</option><option>Piercing</option></select></label><label>Preferred date<input type="date" name="date" required min={new Date(Date.now() - new Date().getTimezoneOffset()*60000).toISOString().slice(0,10)}/></label></div><label>Your idea<textarea name="idea" required rows="3" maxLength="1500" placeholder="Style, placement, size… tell us what you have in mind."/></label><label className="checkbox"><input type="checkbox" required/> I confirm I’m 18 or older.</label><button className="button" type="submit">Continue to WhatsApp <Arrow/></button><small className="form-note">Your booking is confirmed only after the studio receives your advance payment and confirms your appointment via WhatsApp. The studio will share availability and payment details with you.</small></form></dialog>
  );
}


