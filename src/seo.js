import { pageMeta, siteUrl, business } from './data/seo';
export function applySeo(product) {
 const path = location.pathname.endsWith('/') ? location.pathname : location.pathname + '/';
 const [title, description] = product ? [`${product.name} | Shen Tattoo Studio`, product.description || `Explore ${product.name} at Shen Tattoo Studio in Panadura. Ask the studio about availability, sizing and suitable options.`] : (pageMeta[path] || pageMeta['/']);
 const url = siteUrl + path;
 document.title = title;
 function meta(name, content, property=false) { const attr=property?'property':'name'; let el=document.head.querySelector(`meta[${attr}="${name}"]`); if(!el){el=document.createElement('meta');el.setAttribute(attr,name);document.head.append(el);} el.content=content; }
 meta('description', description); meta('robots', path.startsWith('/shop/') && path !== '/shop/' && !product ? 'noindex,follow' : 'index,follow,max-image-preview:large');
 for(const [key,value] of Object.entries({'og:title':title,'og:description':description,'og:url':url,'og:type':'website','og:site_name':'Shen Tattoo Studio','og:image':siteUrl+(product?.image || '/assets/logo.jpg.webp'),'og:locale':'en_LK'}))meta(key,value,true);
 meta('twitter:card','summary_large_image');meta('twitter:title',title);meta('twitter:description',description);meta('twitter:image',siteUrl+(product?.image || '/assets/logo.jpg.webp'));
 let canonical=document.head.querySelector('link[rel=canonical]');if(!canonical){canonical=document.createElement('link');canonical.rel='canonical';document.head.append(canonical);}canonical.href=url;
 let schema=document.getElementById('studio-schema');if(!schema){schema=document.createElement('script');schema.type='application/ld+json';schema.id='studio-schema';document.head.append(schema);}schema.textContent=JSON.stringify(business);
}
