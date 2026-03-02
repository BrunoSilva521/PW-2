/* app.js - lógica da lista de jogos */
const GAMES = [
  {
    id:1,
    title:'Echoes of Aurora',
    genre:'Ação',
    category:'Singleplayer',
    awards:['Melhor arte sonora 2025'],
    platforms:['PC','PS5'],
    price:59.99,
    engagement:120000,
    rating:4.7,
    releaseDate:'2026-02-01',
    description:'Ação cinematográfica com mundo aberto e narrativa envolvente.'
  },
  {
    id:2,
    title:'Starlight Tactics',
    genre:'Estratégia',
    category:'Multiplayer',
    awards:[],
    platforms:['PC','Xbox'],
    price:29.99,
    engagement:45000,
    rating:4.2,
    releaseDate:'2026-01-15',
    description:'Tático em tempo real com mapas dinâmicos e ranking global.'
  },
  {
    id:3,
    title:'Neon Drift',
    genre:'Corrida',
    category:'Singleplayer',
    awards:['Design de pista 2025'],
    platforms:['PC','Switch'],
    price:19.99,
    engagement:80000,
    rating:4.5,
    releaseDate:'2026-02-08',
    description:'Corridas futuristas com customização profunda de veículos.'
  },
  {
    id:4,
    title:'Garden of Whispers',
    genre:'Aventura',
    category:'Indie',
    awards:['Melhor narrativa independente'],
    platforms:['PC'],
    price:14.99,
    engagement:15000,
    rating:4.9,
    releaseDate:'2026-02-10',
    description:'Exploração poética com puzzles ambientais.'
  },
  {
    id:5,
    title:'Cyber Siege',
    genre:'FPS',
    category:'Multiplayer',
    awards:[],
    platforms:['PC','PS5','Xbox'],
    price:49.99,
    engagement:300000,
    rating:4.1,
    releaseDate:'2026-01-28',
    description:'Combate rápido com customização de classes e operadores.'
  },
  {
    id:6,
    title:'Atlas Builders',
    genre:'Simulação',
    category:'Sandbox',
    awards:['Inovação em simulação 2025'],
    platforms:['PC'],
    price:24.99,
    engagement:60000,
    rating:4.3,
    releaseDate:'2026-02-05',
    description:'Construa cidades incríveis com física avançada.'
  },
  {
    id:7,
    title:'Runebound Choir',
    genre:'RPG',
    category:'Singleplayer',
    awards:[],
    platforms:['PC','Switch'],
    price:39.99,
    engagement:22000,
    rating:4.6,
    releaseDate:'2026-02-12',
    description:'RPG tático com ênfase em música e escolhas morais.'
  },
  {
    id:8,
    title:'Pocket Puzzlers',
    genre:'Puzzle',
    category:'Casual',
    awards:[],
    platforms:['Mobile','Switch'],
    price:4.99,
    engagement:110000,
    rating:4.0,
    releaseDate:'2026-01-20',
    description:'Coleção rápida de puzzles para qualquer momento.'
  }
];

// Elementos
const elList = document.getElementById('list');
const elSearch = document.getElementById('search');
const elFilterGenre = document.getElementById('filter-genre');
const elFilterPlatform = document.getElementById('filter-platform');
const elSort = document.getElementById('sort');

function formatPrice(n){
  return n === 0 ? 'Grátis' : new Intl.NumberFormat('pt-BR',{style:'currency',currency:'BRL'}).format(n);
}

function renderStars(rating){
  const full = Math.round(rating);
  return '★'.repeat(full) + '☆'.repeat(5-full);
}

function createCard(game){
  const div = document.createElement('article');
  div.className = 'card';
  div.innerHTML = `
    <div class="row">
      <div>
        <div class="title">${escapeHtml(game.title)}</div>
        <div class="meta small">${escapeHtml(game.genre)} • ${escapeHtml(game.category)}</div>
      </div>
      <div class="price">${formatPrice(game.price)}</div>
    </div>
    <div class="meta">
      <span class="badge">${escapeHtml(game.platforms.join(', '))}</span>
      <span class="badge">${escapeHtml((game.awards.length?game.awards.join(', '):'Sem prêmios'))}</span>
      <span class="badge">${game.engagement.toLocaleString()} players</span>
    </div>
    <div class="row">
      <div class="rating">${renderStars(game.rating)} <span class="small">${game.rating.toFixed(1)}</span></div>
      <button class="details-btn" data-id="${game.id}">Detalhes</button>
    </div>
  `;
  return div;
}

function escapeHtml(s){
  return String(s)
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;');
}

function populateFilters(games){
  const genres = Array.from(new Set(games.map(g=>g.genre))).sort();
  const platforms = Array.from(new Set(games.flatMap(g=>g.platforms))).sort();
  genres.forEach(g=>{
    const o = document.createElement('option'); o.value=g; o.textContent=g; elFilterGenre.appendChild(o);
  });
  platforms.forEach(p=>{
    const o = document.createElement('option'); o.value=p; o.textContent=p; elFilterPlatform.appendChild(o);
  });
}

function filterAndSort(games){
  let out = games.slice();
  const q = elSearch.value.trim().toLowerCase();
  const genre = elFilterGenre.value;
  const platform = elFilterPlatform.value;
  const sort = elSort.value;

  if(q){
    out = out.filter(g=> (g.title+" "+g.genre+" "+g.platforms.join(' ')).toLowerCase().includes(q));
  }
  if(genre) out = out.filter(g=>g.genre===genre);
  if(platform) out = out.filter(g=>g.platforms.includes(platform));

  if(sort==='newest'){
    out.sort((a,b)=> new Date(b.releaseDate) - new Date(a.releaseDate));
  } else if(sort==='rating'){
    out.sort((a,b)=> b.rating - a.rating);
  } else if(sort==='price-asc'){
    out.sort((a,b)=> a.price - b.price);
  } else if(sort==='price-desc'){
    out.sort((a,b)=> b.price - a.price);
  }
  return out;
}

function render(games){
  elList.innerHTML='';
  const out = filterAndSort(games);
  if(out.length===0){
    const e = document.createElement('div'); e.className='empty'; e.textContent='Nenhum jogo encontrado com os filtros atuais.'; elList.appendChild(e); return;
  }
  out.forEach(g=>{
    const card = createCard(g);
    elList.appendChild(card);
  });
}

// Modal details
function showDetails(id){
  const game = GAMES.find(x=>x.id===Number(id));
  if(!game) return;
  const modal = document.createElement('div'); modal.className='modal';
  const sheet = document.createElement('div'); sheet.className='sheet';
  sheet.innerHTML = `
    <button class="close">Fechar</button>
    <h2>${escapeHtml(game.title)}</h2>
    <p class="small">${escapeHtml(game.genre)} • ${escapeHtml(game.category)} • ${escapeHtml(game.platforms.join(', '))}</p>
    <p>${escapeHtml(game.description)}</p>
    <p class="small">Prêmios: ${game.awards.length?escapeHtml(game.awards.join(', ')):'Nenhum'}</p>
    <p class="small">Lançamento: ${escapeHtml(game.releaseDate)} — Engajamento: ${game.engagement.toLocaleString()}</p>
  `;
  modal.appendChild(sheet);
  document.body.appendChild(modal);
  sheet.querySelector('.close').addEventListener('click', ()=> modal.remove());
  modal.addEventListener('click', (ev)=>{ if(ev.target===modal) modal.remove(); });
}

// Event wiring
function wire(){
  populateFilters(GAMES);
  render(GAMES);

  elList.addEventListener('click',(ev)=>{
    const btn = ev.target.closest('.details-btn');
    if(btn) showDetails(btn.dataset.id);
  });

  const update = ()=> render(GAMES);
  let timer = null;
  elSearch.addEventListener('input', ()=>{
    clearTimeout(timer);
    timer = setTimeout(update, 220);
  });
  elFilterGenre.addEventListener('change', update);
  elFilterPlatform.addEventListener('change', update);
  elSort.addEventListener('change', update);
}

// Inicializa quando documento pronto
if(document.readyState==='loading'){
  document.addEventListener('DOMContentLoaded', wire);
} else wire();
