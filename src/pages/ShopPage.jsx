import React, { useEffect, useState } from 'react';
import { products } from '../data/products';
import Footer from '../components/Footer';
import ProductCard from '../components/ProductCard';
import './ShopPage.css';

export default function ShopPage() {
  const [category, setCategory] = useState('All items');
  const [search, setSearch] = useState('');
  const [sort, setSort] = useState('featured');
  
  const categories = ['All items', ...new Set(products.map(product => product.category))];
  const visible = products.filter(product => (category === 'All items' || product.category === category) && `${product.name} ${product.category}`.toLowerCase().includes(search.toLowerCase().trim())).sort((a, b) => sort === 'az' ? a.name.localeCompare(b.name) : sort === 'za' ? b.name.localeCompare(a.name) : 0);
  return <><main className="shop-page" id="home">
    <nav className="shop-breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">›</span><span aria-current="page">Collection</span></nav>
    <section className="piercing-hero" aria-labelledby="piercing-hero-title">
      <img className="piercing-hero-image" src="/assets/piercing-hero-reference.png.webp" alt="Woman wearing gold ear, nose and lip piercing jewellery" width="2172" height="724" fetchPriority="high"/>
      <div className="piercing-hero-copy">
        <p className="piercing-hero-eyebrow">PIERCING AT SHEN</p>
        <h1 id="piercing-hero-title">YOUR NEXT<br/>PIERCING.</h1>
        <p className="piercing-hero-description">Visit our studio for piercing services. Piercing jewellery is also available to buy in person.</p>
        <a className="piercing-hero-cta" href="#shop-collection">View piercing jewellery <span aria-hidden="true">→</span></a>
      </div>
    </section>
    <div id="shop-collection" className="shop-collection">
    <header className="shop-heading"><p className="shop-title-eyebrow">SHEN TATTOO STUDIO</p><h2>Jewellery for your piercing</h2><p>Alongside our piercing services, we also sell piercing jewellery and aftercare at the studio. Browse the collection before your visit, then ask us about availability and the right fit for your piercing. Purchases are made in studio.</p></header>
    <div className="shop-layout">
      <aside className="shop-sidebar"><h2>Browse jewellery & aftercare</h2><div className="shop-category-list" role="group" aria-label="Product category">{categories.map(value => <button key={value} aria-pressed={category === value} onClick={() => setCategory(value)}><span>{value}</span><span>{value === 'All items' ? products.length : products.filter(product => product.category === value).length}</span></button>)}</div></aside>
      <section className="shop-results" aria-label="Client selection guide">
        <div className="shop-toolbar"><p role="status">{visible.length} {visible.length === 1 ? 'option' : 'options'}</p><div className="shop-tools"><label><span>Search collection</span><input type="search" placeholder="Search collection" value={search} onChange={event => setSearch(event.target.value)}/></label><label className="shop-sort"><span>Sort by</span><select aria-label="Sort options" value={sort} onChange={event => setSort(event.target.value)}><option value="featured">Default order</option><option value="az">Name: A–Z</option><option value="za">Name: Z–A</option></select></label></div></div>
        <div className="shop-grid">{visible.map(product => <ProductCard key={product.id} product={product}/>)}</div>
        {visible.length === 0 && <div className="shop-empty"><h2>No matching items</h2><p>Try another search or browse the full collection.</p><button onClick={() => { setSearch(''); setCategory('All items'); }}>Show all items</button></div>}
      </section>
    </div>
    </div>
  </main><Footer/></>;
}




