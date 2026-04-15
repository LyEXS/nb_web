"use strict";

/* ── ÉTAT GLOBAL ── */
const A = {
  user: {}, svc: null, ref: 1, rflt: 'all', bsvc: null, toastT: null,
  notifLog: [], unread: 0,
  ncfg: { banner: true, badge: true, sound: false, browser: false },
  ft: { vld: true, ref: true, mesh: true, notifBanner: true, notifSound: false, export: false, toast: true },
  reqs: [],

  services: [
    { id:'visa',  name:'Visa & Voyage',   desc:'Visa Schengen, touristique, étudiant ou professionnel. Dossier géré de A à Z.', icon:'✈️', bg:'linear-gradient(135deg,#111827,#1E3A5F)', on:true },
    { id:'immo',  name:'Immobilier',      desc:'Achat, location, investissement. Nos experts vous accompagnent.',                icon:'🏠', bg:'linear-gradient(135deg,#1B5E42,#2A9D6F)', on:true },
    { id:'info',  name:'Informatique',    desc:'Sites web, applications, formations et solutions digitales sur mesure.',        icon:'💻', bg:'linear-gradient(135deg,#B8934A,#D4AF70)', on:true },
    { id:'autre', name:'Autre demande',   desc:"Besoin spécifique ? Notre équipe vous oriente et conseille.",                   icon:'✦',  bg:'linear-gradient(135deg,#475569,#94A3B8)', on:true }
  ],

  ff: {
    visa: [
      { t:'select',     l:'Type de visa',              o:"Schengen — Tourisme\nVisa Étudiant\nVisa Professionnel\nVisa Long Séjour\nVisa Transit", r:true },
      { t:'text',       l:'Pays de destination',       p:'France, Espagne, Allemagne…', r:true },
      { t:'date',       l:'Date de départ prévue',     r:true },
      { t:'select',     l:'Durée du séjour',           o:"Moins d'1 mois\n1 à 3 mois\n3 à 6 mois\nPlus de 6 mois", r:false },
      { t:'section',    l:'Documents disponibles' },
      { t:'checkgroup', l:'Documents en votre possession', k:"Passeport valide (+6 mois)\nJustificatif de revenus\nRéservation hôtelière\nAssurance voyage\nLettre d'invitation", r:false },
      { t:'textarea',   l:'Informations complémentaires', p:'Situation professionnelle, voyages antérieurs…', r:false }
    ],
    immo: [
      { t:'select',     l:'Type de bien',        o:'Appartement\nVilla / Maison\nTerrain\nLocal commercial', r:true },
      { t:'select',     l:'Type de transaction', o:'Achat\nLocation\nInvestissement locatif', r:true },
      { t:'text',       l:'Ville / Région',      p:'Sétif, Alger, Oran…', r:true },
      { t:'text',       l:'Budget (DZD)',         p:'Ex : 8 000 000', r:false },
      { t:'number',     l:'Surface souhaitée (m²)', p:'80', r:false },
      { t:'checkgroup', l:'Critères essentiels',  k:'Proche école\nParking inclus\nAscenseur\nJardin ou terrasse', r:false },
      { t:'textarea',   l:'Précisions supplémentaires', p:'Délai, financement, localisation…', r:false }
    ],
    info: [
      { t:'select',     l:'Type de prestation',     o:'Site vitrine\nSite e-commerce\nApplication mobile\nLogiciel métier\nFormation\nMaintenance & Support', r:true },
      { t:'text',       l:'Nom du projet',           p:'Mon Projet Web', r:true },
      { t:'select',     l:'Budget estimé',           o:'Moins de 50 000 DZD\n50 000–200 000 DZD\n200 000–500 000 DZD\nPlus de 500 000 DZD', r:false },
      { t:'checkgroup', l:'Fonctionnalités souhaitées', k:'Paiement en ligne\nEspace membre\nTableau de bord\nApplication mobile\nRéférencement SEO', r:false },
      { t:'textarea',   l:'Description du projet',   p:'Vos objectifs, audience cible…', r:false }
    ],
    autre: [
      { t:'select',   l:'Catégorie',           o:'Conseil & Orientation\nTraduction / Légalisation\nAssurance\nFormation professionnelle\nAutre', r:true },
      { t:'select',   l:'Urgence',             o:'Pas urgent\nCette semaine\nSous 48h\nImmédiatement', r:true },
      { t:'text',     l:"Objet de la demande", p:'Résumez votre besoin', r:true },
      { t:'textarea', l:'Description détaillée', p:'Situation actuelle, attentes…', r:false }
    ]
  }
};

/* ── CREDENTIALS (SHA-256) ── */
// admin / Admin@NB2026
const CREDS = {
  u: "8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918",
  p: "51ccc1745b43e5bf2614934234026948fa8358a5ba0259bad9ec271da9eba90d"
};
const SES = { ok: false, try: 0, max: 5, lock: null };

async function hs(s) {
  const b = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(s));
  return Array.from(new Uint8Array(b)).map(x => x.toString(16).padStart(2,'0')).join('');
}

const xss = s => (s+'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
const TL = { text:'Texte', email:'E-mail', tel:'Téléphone', number:'Nombre', date:'Date', select:'Liste', textarea:'Texte long', checkbox:'Case', checkgroup:'Cases', section:'Séparateur' };
const SM = { wait:{c:'sw2',t:'En attente'}, prog:{c:'sg',t:'En cours'}, done:{c:'sd',t:'Traité'} };
