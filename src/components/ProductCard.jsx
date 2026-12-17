import React, { useState } from 'react';
import '../pages/ShopPage.css';

export default function ProductCard({ product }) {
  const wornImage = product.wornImage || (!product.image?.startsWith('/uploads/') && product.finishes.length ? `/assets/products/${product.id}-worn.png.webp` : '');
  const [finish, setFinish] = useState(product.finishes[0] || '');
  return <article className="shop-card" id={product.id}>
    <a className={`shop-product-image${wornImage ? ' has-worn-preview' : ''}`} href={`/shop/${product.id}/`}>
      <img className="shop-packshot" src={product.image || `/assets/products/${product.id}.png.webp`} alt={`${product.name} — AI-generated product preview`} width="1024" height="1024" loading="lazy"/>
      {wornImage && <><img className="shop-worn-preview" src={wornImage} alt={`Styling preview of a person wearing ${product.name}`} width="1024" height="1024" loading="lazy"/><span className="shop-hover-hint">See it worn</span></>}
    </a>
    <div className="shop-card-details"><p className="shop-category">{product.category}</p><h2><a href={`/shop/${product.id}/`}>{product.name}</a></h2>
      {product.finishes.length > 0 ? <fieldset className="shop-finishes"><legend>Preferred finish</legend>{product.finishes.map(value => <label key={value} title={value}><input type="radio" name={`finish-${product.id}`} value={value} checked={finish === value} onChange={() => setFinish(value)}/><span className={`shop-swatch ${value.toLowerCase()}`} aria-hidden="true"/><span className="shop-finish-name">{value}</span></label>)}</fieldset> : <p className="shop-care-note">Ask us about available aftercare options.</p>}
      <p className="shop-price">Available to buy in studio <span>Ask us about availability and fit</span></p><a className="button shop-enquire" href={`/shop/${product.id}/?finish=${encodeURIComponent(finish)}`}>View details <span aria-hidden="true">↗</span></a>
    </div>
  </article>;
}



