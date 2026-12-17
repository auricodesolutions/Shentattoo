import React, { useEffect, useState } from 'react';
import { products, productEnquiry } from '../data/products';
import Footer from '../components/Footer';
import './ShopPage.css';
import './ProductPage.css';

const descriptions = {
  'flower-stud': 'A flower-shaped detail on a flat-back labret design, for a delicate finishing touch to your jewellery collection.',
  'gem-stud': 'A simple gemstone detail on a flat-back labret design, with a subtle sparkle that is easy to style.',
  'nose-ring': 'A clean, circular hoop design for a minimal look. Ask the studio about suitable sizing and available options.',
  'horseshoe': 'A classic horseshoe silhouette with rounded ends. Speak with the studio about sizing and suitability for your piercing.',
  'navel-bar': 'A curved bar design with two gemstone details for a sparkling finishing touch.',
  'piercing-care': 'Explore piercing aftercare options with the studio. Message us for the actual product, ingredients, size and manufacturer’s instructions.',
  'tattoo-care': 'Explore tattoo aftercare options with the studio. Message us for the actual product, ingredients, size and manufacturer’s instructions.',
};

export default function ProductPage() {
  const product = products.find(item => item.id === window.location.pathname.split('/')[2]);
  const requestedFinish = new URLSearchParams(window.location.search).get('finish');
  const [finish, setFinish] = useState(product?.finishes.includes(requestedFinish) ? requestedFinish : product?.finishes[0] || '');
  const [worn, setWorn] = useState(false);
  
  if (!product) return <><main className="product-page"><h1>Item not found</h1><p>This item is not in our current collection.</p><a className="button" href="/shop/">Back to collection ↗</a></main><Footer/></>;
  const wornImage = product.wornImage || (!product.image?.startsWith('/uploads/') && product.finishes.length ? `/assets/products/${product.id}-worn.png.webp` : '');
  const description = product.description || descriptions[product.id];
  const related = products.filter(item => item.id !== product.id).sort((a, b) => Number(b.category === product.category) - Number(a.category === product.category)).slice(0, 4);
  return <><main className="product-page" id="home">
    <nav className="shop-breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">›</span><a href="/shop/">Collection</a><span aria-hidden="true">›</span><span aria-current="page">{product.name}</span></nav>
    <div className="product-layout">
      <div className="product-gallery"><div className="product-main-image"><img src={worn && wornImage ? wornImage : (product.image || `/assets/products/${product.id}.png.webp`)} alt={`${product.name}${worn ? ' worn styling' : ''}, AI-generated product preview`} width="1024" height="1024" fetchPriority="high"/></div>{wornImage && <div className="product-image-choices" role="group" aria-label="Product photographs"><button aria-pressed={!worn} onClick={() => setWorn(false)}>Product image</button><button aria-pressed={worn} onClick={() => setWorn(true)}>See it worn</button></div>}<p>AI-generated preview. Actual product and finish may vary.</p></div>
      <section className="product-info" aria-labelledby="product-name"><p className="shop-category">{product.category}</p><h1 id="product-name">{product.name}</h1><p className="product-price">Available to buy in studio</p><p className="product-intro">{description}</p>
        {product.finishes.length > 0 && <fieldset className="shop-finishes product-finishes"><legend>Preferred finish: <strong>{finish}</strong></legend>{product.finishes.map(value => <label key={value}><input type="radio" name="product-finish" value={value} checked={finish === value} onChange={() => setFinish(value)}/><span className={`shop-swatch ${value.toLowerCase()}`} aria-hidden="true"/><span className="shop-finish-name">{value}</span></label>)}</fieldset>}
        <div className="product-specs"><div><span>{product.finishes.length ? 'Size & fit' : 'Size & ingredients'}</span><strong>Confirm with the studio</strong></div><div><span>Your selection</span><strong>Discuss with the studio</strong></div></div>
        <a className="button product-whatsapp" href={productEnquiry(product, finish)} target="_blank" rel="noopener noreferrer">Ask about a studio visit <span aria-hidden="true">↗</span></a><p className="product-order-note">Visit us for your piercing or to buy jewellery and aftercare. Ask the studio to confirm availability and suitability before your visit.</p>
        <details className="product-details" open><summary>About this option</summary><p>{description}</p><dl><div><dt>Selected option</dt><dd>{product.name}</dd></div><div><dt>Category</dt><dd>{product.category}</dd></div>{finish && <div><dt>Requested finish</dt><dd>{finish}</dd></div>}</dl><p>Piercing jewellery is available to buy at the studio alongside our piercing services. These previews show the types of jewellery you can ask about. We will confirm available pieces, materials and sizing in person.</p></details>
        <details className="product-details"><summary>How to choose</summary><p>Visit the studio for your piercing or to purchase jewellery and aftercare. We can help you choose a suitable piece and confirm the fit. Tap “Ask about a studio visit” to check availability before you come.</p></details>
      </section>
    </div>
    <section className="product-related" aria-labelledby="related-heading"><h2 id="related-heading">You may also like</h2><div className="product-related-grid">{related.map(item => <a className="product-related-card" href={`/shop/${item.id}/`} key={item.id}><img src={item.image || `/assets/products/${item.id}.png.webp`} alt={item.name} width="1024" height="1024" loading="lazy"/><div><p className="shop-category">{item.category}</p><h3>{item.name}</h3><span>View item ↗</span></div></a>)}</div></section>
  </main><Footer/></>;
}



