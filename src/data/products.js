// Preview catalogue. Replace these entries with confirmed inventory and photography.
export const shopWhatsAppNumber = '94769969918';
export const products = [
  { id: 'flower-stud', name: 'Flower Labret Stud', category: 'Labret studs', kind: 'flower', finishes: ['Silver', 'Gold'] },
  { id: 'gem-stud', name: 'Gem Labret Stud', category: 'Labret studs', kind: 'gem', finishes: ['Silver', 'Gold'] },
  { id: 'nose-ring', name: 'Classic Nose Ring', category: 'Nose jewellery', kind: 'ring', finishes: ['Silver', 'Gold'] },
  { id: 'horseshoe', name: 'Circular Barbell', category: 'Circular barbells', kind: 'horseshoe', finishes: ['Silver', 'Gold'] },
  { id: 'navel-bar', name: 'Double Gem Navel Bar', category: 'Navel jewellery', kind: 'navel', finishes: ['Silver', 'Gold'] },
  { id: 'star-stud', name: 'Star Labret Stud', category: 'Labret studs', finishes: ['Silver', 'Gold'], description: 'A polished star-shaped labret design for a simple celestial detail.' },
  { id: 'moon-stud', name: 'Crescent Moon Labret Stud', category: 'Labret studs', finishes: ['Silver', 'Gold'], description: 'A crescent moon labret design with a smooth, minimal silhouette.' },
  { id: 'heart-stud', name: 'Heart Labret Stud', category: 'Labret studs', finishes: ['Silver', 'Gold'], description: 'A heart-shaped labret design for a soft, understated finishing touch.' },
  { id: 'marquise-stud', name: 'Marquise Fan Cartilage Stud', category: 'Cartilage studs', finishes: ['Silver', 'Gold'], description: 'Three marquise-shaped gemstone details arranged in a delicate fan.' },
  { id: 'opal-stud', name: 'Opal-Style Labret Stud', category: 'Labret studs', finishes: ['Silver', 'Gold'], description: 'An opal-style round detail with a soft iridescent appearance.' },
  { id: 'triple-gem-stud', name: 'Triple Gem Cartilage Stud', category: 'Cartilage studs', finishes: ['Silver', 'Gold'], description: 'A curved trio of round gemstone details for a subtle sparkle.' },
  { id: 'beaded-hoop', name: 'Beaded Ear Hoop', category: 'Ear hoops', finishes: ['Silver', 'Gold'], description: 'A circular hoop design with a fine beaded detail along the outer edge.' },
  { id: 'crystal-hoop', name: 'Crystal Ear Hoop', category: 'Ear hoops', finishes: ['Silver', 'Gold'], description: 'A compact hoop design with a row of clear gemstone details.' },
  { id: 'ball-nose-stud', name: 'Ball End Nose Stud', category: 'Nose jewellery', finishes: ['Silver', 'Gold'], description: 'A minimal nose stud design with a small, rounded ball end.' },
  { id: 'butterfly-navel', name: 'Butterfly Navel Bar', category: 'Navel jewellery', finishes: ['Silver', 'Gold'], description: 'A curved navel bar design with a butterfly-shaped gemstone detail.' },
  { id: 'piercing-care', name: 'Piercing Aftercare', category: 'Aftercare', kind: 'spray', finishes: [] },
  { id: 'tattoo-care', name: 'Tattoo Aftercare', category: 'Aftercare', kind: 'jar', finishes: [] },
];
export function productEnquiry(product, finish) {
  const message = [
    'Hi Shen Tattoo Studio!',
    '',
    "I'm exploring options for my studio visit and like this selection:",
    `Selected option: ${product.name}`,
    `Category: ${product.category}`,
    ...(finish ? [`Preferred finish: ${finish}`] : []),
    '',
    'I would like to visit for a piercing or to buy jewellery or aftercare at the studio. Could you confirm availability for this item and help me plan my visit?',
    'Thank you!',
  ].join('\n');
  return `https://wa.me/${shopWhatsAppNumber}?text=${encodeURIComponent(message)}`;
}

