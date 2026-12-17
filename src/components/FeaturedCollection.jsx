import React from 'react';
import { products } from '../data/products';
import Arrow from './Arrow';
import ProductCard from './ProductCard';
import './FeaturedCollection.css';

const featuredIds = ['flower-stud', 'nose-ring', 'marquise-stud', 'crystal-hoop'];


export default function FeaturedCollection() {
  const featuredProducts = products.filter(product => product.pinned).slice(0, 4);
  return <section className="featured-collection" id="featured-collection" aria-labelledby="featured-collection-title">
    <header className="featured-collection-heading reveal">
      <div><p className="eyebrow">PIERCING AT SHEN</p><h2 id="featured-collection-title">Piercing &amp; <em>jewellery.</em></h2></div>
      <a className="featured-view-all" href="/shop/">View jewellery <Arrow/></a>
    </header>
    <div className="featured-collection-grid">
      {featuredProducts.map(product => <ProductCard key={product.id} product={product}/>)}
    </div>
    <p className="featured-collection-note">Visit us for your next piercing. Piercing jewellery is also available to buy at the studio, with help choosing the right fit for your piercing.</p>
  </section>;
}

