<?php
use App\Core\Helpers;

// a passarela não depende do banco: se as configurações não carregarem, usa os padrões
$cfg = static function (string $k, string $d): string {
    try {
        return (string) Helpers::setting($k, $d);
    } catch (\Throwable) {
        return $d;
    }
};
$store = $cfg('store_name', 'Ateliê Mariah');
$base = Helpers::appUrl();
$ig = ltrim($cfg('instagram', ''), '@');
$wapp = static function (string $msg) use ($cfg): string {
    return 'https://wa.me/' . preg_replace('/\D+/', '', $cfg('whatsapp', '5511999999999')) . '?text=' . rawurlencode($msg);
};
$dir = dirname(__DIR__, 3) . '/public/assets/lookbook/';

// cada vestido: foto real da loja (modelo recortada do fundo de estúdio) + detalhe do corpete da mesma foto
$looks = [
    ['id' => 'tiffany',   'nome' => 'Vestido Sereia',        'cor' => 'Verde tiffany'],
    ['id' => 'esmeralda', 'nome' => 'Vestido Sereia',        'cor' => 'Verde esmeralda'],
    ['id' => 'marsala',   'nome' => 'Vestido Ombro a Ombro', 'cor' => 'Marsala'],
    ['id' => 'evaze',     'nome' => 'Vestido Evazê',         'cor' => 'Azul-marinho em tule'],
    ['id' => 'royal',     'nome' => 'Vestido Sereia',        'cor' => 'Azul royal'],
    ['id' => 'pink',      'nome' => 'Vestido Princesa',      'cor' => 'Rosa pink'],
];
$sheet = json_decode((string) @file_get_contents($dir . 'folhas.json'), true) ?: [];
$data = [];
foreach ($looks as $i => $l) {
    $data[] = [
        'id' => $l['id'], 'nome' => $l['nome'], 'cor' => $l['cor'],
        'x' => $sheet['modelos']['x'][$i] ?? [0, 1],
        'p' => $sheet['pecas']['inteiro'][$i] ?? [0, 1, 0, 1],
        'd' => $sheet['pecas']['detalhe'][$i] ?? [0, 1, 0, 1],
        'wa' => $wapp('Olá! Vi o ' . $l['nome'] . ' ' . mb_strtolower($l['cor']) . ' na passarela do site e quero saber mais.'),
    ];
}
$ver = (string) @filemtime($dir . 'modelos.webp');
$dim = ['m' => [$sheet['modelos']['w'] ?? 1, $sheet['modelos']['h'] ?? 1], 'p' => [$sheet['pecas']['w'] ?? 1, $sheet['pecas']['h'] ?? 1]];
$waGeral = $wapp('Olá! Vim pela passarela do site e quero conhecer os vestidos.');
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Passarela | <?= Helpers::e($store) ?></title>
<meta name="robots" content="noindex,follow">
<meta name="description" content="Passarela do <?= Helpers::e($store) ?>: seis vestidos de festa em fila rumo ao fundo e, a cada arrastada, o próximo vem para a frente.">
<link rel="canonical" href="<?= Helpers::e($base . '/amostra') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Michroma&display=swap" rel="stylesheet">
<style>
:root{--u:min(calc(100vw/1600),calc(100vh/900));--ink:#16191f;--mid:#737b86;--dim:#a4adb8;--line:#e6ebf0;--ice:#e9f0f7}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:#fff}
body{font-family:Inter,system-ui,sans-serif;color:var(--ink);-webkit-font-smoothing:antialiased;overflow:hidden}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;background:none;border:0;cursor:pointer}
ul{list-style:none}
.wide{font-family:Michroma,sans-serif;text-transform:uppercase}
.page{height:100svh;min-height:520px;display:grid;grid-template-rows:auto 1fr;background:#fff}
header{position:relative;z-index:5;background:#fff;padding:calc(20*var(--u)) calc(46*var(--u)) calc(15*var(--u))}
.r1{display:grid;grid-template-columns:1fr auto 1fr;align-items:center}
.brand{font-size:calc(15.5*var(--u));letter-spacing:.2em}
.tabs{display:flex;gap:calc(48*var(--u));font-size:calc(14.5*var(--u));letter-spacing:.14em;color:var(--dim)}
.tabs a{transition:color .25s}
.tabs a:hover,.tabs .on{color:var(--ink)}
.acct{justify-self:end;display:flex;align-items:center;gap:calc(22*var(--u));font-size:calc(9.5*var(--u));letter-spacing:.12em}
.acct svg{width:calc(17*var(--u));height:calc(17*var(--u));fill:none;stroke:currentColor;stroke-width:1.5}
.r2{display:flex;justify-content:center;gap:calc(60*var(--u));margin-top:calc(17*var(--u));font-size:calc(9.5*var(--u));letter-spacing:.14em}
.r2 a{transition:color .2s}.r2 a:hover{color:var(--mid)}
main{position:relative;display:grid;grid-template-columns:1fr calc(372*var(--u));min-height:0}
.stage{position:relative;overflow:hidden;min-width:0;touch-action:pan-y;user-select:none;-webkit-user-select:none;cursor:none;
  background:linear-gradient(transparent 60%,rgba(255,255,255,.72) 100%),linear-gradient(90deg,#f1f5fa 0%,#e7eff6 38%,#eef4f9 62%,#f6f9fc 100%)}
.line{position:absolute;inset:0}
.m{position:absolute;left:0;top:0;transform-origin:0 0;will-change:transform,filter;cursor:none}
.m svg{display:block;position:relative;width:100%;height:100%}
.m:before{content:"";position:absolute;left:8%;right:8%;bottom:-1.6%;height:3.6%;border-radius:50%;background:radial-gradient(closest-side,rgba(70,85,105,.24),transparent)}
.intro{position:absolute;z-index:2;left:calc(46*var(--u));top:calc(36*var(--u));width:calc(390*var(--u));pointer-events:none}
.intro h2{font-weight:400;font-size:calc(22*var(--u));line-height:1.2;letter-spacing:.16em;white-space:nowrap}
.intro p{margin-top:calc(16*var(--u));font-size:calc(14*var(--u));line-height:1.62;letter-spacing:.012em;color:var(--mid)}
.tag{position:absolute;z-index:2;left:calc(46*var(--u));bottom:calc(44*var(--u))}
.look{display:flex;font-size:calc(29*var(--u));line-height:calc(38*var(--u));letter-spacing:.14em;gap:.5em;pointer-events:none}
.win{height:calc(38*var(--u));overflow:hidden}
.roll{display:block;will-change:transform}
.roll b{display:block;font-weight:400;height:calc(38*var(--u))}
.shop{display:inline-block;margin-top:calc(13*var(--u));font-size:calc(9.5*var(--u));letter-spacing:.14em;padding-bottom:calc(4*var(--u));border-bottom:1px solid currentColor}
.ring{position:absolute;z-index:4;left:0;top:0;width:calc(46*var(--u));height:calc(46*var(--u));margin:calc(-23*var(--u)) 0 0 calc(-23*var(--u));border:calc(2.5*var(--u)) solid #16191f;border-radius:99px;pointer-events:none;opacity:0;transition:width .22s cubic-bezier(.2,.8,.2,1),height .22s cubic-bezier(.2,.8,.2,1),margin .22s cubic-bezier(.2,.8,.2,1),opacity .2s}
.ring.show{opacity:1}
.ring.drag{width:calc(84*var(--u));height:calc(34*var(--u));margin:calc(-17*var(--u)) 0 0 calc(-42*var(--u))}
.rail{position:relative;overflow:hidden;background:#f3f6fa;min-height:0;touch-action:pan-x pinch-zoom;user-select:none;-webkit-user-select:none}
.card{position:absolute;left:0;top:0;width:100%;display:flex;flex-direction:column;padding:calc(18*var(--u)) calc(24*var(--u)) calc(18*var(--u));will-change:transform;background:#f3f6fa}
.card.alt{background:#fff}
.fav{position:absolute;left:calc(22*var(--u));top:calc(18*var(--u));width:calc(22*var(--u));height:calc(22*var(--u));z-index:1;color:var(--ink)}
.fav svg{width:100%;height:100%;fill:none;stroke:currentColor;stroke-width:1.4;transition:fill .2s}
.fav[aria-pressed=true] svg{fill:#d8a7a0;stroke:#b98179}
.shot{flex:1;min-height:0;display:block}
.shot svg{display:block;width:100%;height:100%}
.meta{display:grid;grid-template-columns:1fr auto;align-items:end;margin-top:calc(8*var(--u))}
.meta h3{font-weight:400;font-size:calc(9.5*var(--u));letter-spacing:.14em}
.meta span{display:block;grid-column:1;margin-top:calc(6*var(--u));font-size:calc(12.5*var(--u));color:var(--mid);letter-spacing:.03em}
.add{grid-column:2;grid-row:1/3;width:calc(26*var(--u));height:calc(26*var(--u));position:relative;transition:transform .2s}
.add:before,.add:after{content:"";position:absolute;left:50%;top:50%;width:calc(15*var(--u));height:1.5px;margin:-.75px 0 0 calc(-7.5*var(--u));background:var(--ink)}
.add:after{transform:rotate(90deg)}
.add:hover{transform:rotate(90deg)}
.wait{position:fixed;inset:0;z-index:9;background:#f1f5fa;transition:opacity .5s;pointer-events:none}
.wait.gone{opacity:0}
button:focus-visible,a:focus-visible,.stage:focus-visible{outline:2px solid var(--ink);outline-offset:3px}
@media (max-width:820px){
  :root{--u:1px}
  header{padding:14px 16px 12px}
  .r1{grid-template-columns:1fr auto}
  .tabs,.r2,.acct>a:not(.keep){display:none}
  .brand{font-size:14px}
  main{grid-template-columns:1fr;grid-template-rows:1fr 190px}
  .stage{cursor:auto}.m{cursor:auto}.ring{display:none}
  .intro{left:16px;top:18px;width:calc(100% - 32px)}
  .intro h2{font-size:17px}
  .intro p{display:none}
  .tag{left:16px;bottom:18px}
  .look{font-size:22px;line-height:30px}.win,.roll b{height:30px}
  .card{width:160px;height:100%;padding:12px}
  .fav{left:10px;top:10px}
}
</style>
</head>
<body>
<div class="page">
  <header>
    <div class="r1">
      <a class="brand wide" href="/" aria-label="<?= Helpers::e($store) ?>"><?= Helpers::e($store) ?></a>
      <nav class="tabs wide" aria-label="Seções"><a class="on" href="/amostra" aria-current="page">Passarela</a><a href="/catalogo">Catálogo</a><a href="/categoria/novidades">Novidades</a><a href="/categoria/colecao-atelier">Coleção Festa</a></nav>
      <div class="acct wide">
        <a class="keep" href="<?= Helpers::e($waGeral) ?>" target="_blank" rel="noopener">WhatsApp</a>
        <a href="/busca" aria-label="Buscar"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg></a>
        <a href="/favoritos" aria-label="Favoritos"><svg viewBox="0 0 24 24"><path d="M12 20S3.5 15 3.5 9A4.6 4.6 0 0 1 12 6.6 4.6 4.6 0 0 1 20.5 9C20.5 15 12 20 12 20Z"/></svg></a>
        <a href="/carrinho" aria-label="Sacola"><svg viewBox="0 0 24 24"><path d="M5 8h14l1 13H4Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg></a>
        <a href="/carrinho">Carrinho</a>
      </div>
    </div>
    <nav class="r2 wide" aria-label="Departamentos"><a href="/trocas">Trocas e entregas</a><a href="/privacidade">Privacidade</a><?php if ($ig !== ''): ?><a href="https://instagram.com/<?= Helpers::e(rawurlencode($ig)) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?></nav>
  </header>
  <main>
    <section class="stage" id="stage" aria-label="Passarela de vestidos. Arraste, role ou use as setas para trocar de look." tabindex="0">
      <div class="line" id="line"></div>
      <div class="intro">
        <h2 class="wide">Coleção Festa</h2>
        <p>Vestidos de festa feitos sob medida, com caimento de alta costura. Formatura, debutante, madrinha: arraste a passarela e escolha o seu momento.</p>
      </div>
      <div class="tag">
        <div class="look wide" aria-live="polite"><span>Look</span><span class="win"><span class="roll" id="roll"></span></span></div>
        <a class="shop wide" id="shop" href="<?= Helpers::e($data[0]['wa']) ?>" target="_blank" rel="noopener">Quero este vestido</a>
      </div>
      <div class="ring" id="ring"></div>
    </section>
    <aside class="rail" id="rail" aria-label="Peças deste look"></aside>
  </main>
</div>
<div class="wait" id="wait"></div>
<script>
const V='<?= Helpers::e($ver) ?>',DIM=<?= json_encode($dim) ?>;
const MODELS='/assets/lookbook/modelos.webp?v='+V,PIECES='/assets/lookbook/pecas.webp?v='+V;
const LOOKS=<?= json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
// caixa de cada modelo na folha (x0, x1) e de cada peça (x0, x1, y0, y1): um vestido inteiro e o detalhe do corpete por look
const Y0=48,Y1=496;
const ITEMS=LOOKS.flatMap(l=>[
  {box:l.p,name:l.nome,sub:l.cor,wa:l.wa},
  {box:l.d,name:'Detalhe do corpete',sub:l.nome+' · '+l.cor,wa:l.wa}]);
const FIRST=1;
// profundidade d = -1 (saindo pelo trilho) a d = 5 (chegando do fundo)
const KX=[1.2,.744,.496,.346,.235,.15,.085],KF=[1.14,.89,.777,.704,.651,.616,.59],KH=[1.18,.832,.574,.436,.334,.258,.19],
      KB=[0,0,1.5,4,8,12,17],KO=[1,1,1,1,.86,.5,0];
const N=LOOKS.length,$=id=>document.getElementById(id),calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
const stage=$('stage'),rail=$('rail'),ring=$('ring'),roll=$('roll'),line=$('line'),shop=$('shop');
const wrap=(x,n)=>((x%n)+n)%n,clamp=(x,a,b)=>Math.min(b,Math.max(a,x));
const NS='http://www.w3.org/2000/svg',esc=s=>s.replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
function crop(href,x0,y0,w,h,sheetW,sheetH){
  const s=document.createElementNS(NS,'svg');s.setAttribute('viewBox',`${x0} ${y0} ${w} ${h}`);s.setAttribute('aria-hidden','true');
  const f=document.createElementNS(NS,'svg');[['x',x0],['y',y0],['width',w],['height',h],['viewBox',`${x0} ${y0} ${w} ${h}`]].forEach(([k,v])=>f.setAttribute(k,v));
  const i=document.createElementNS(NS,'image');i.setAttribute('href',href);i.setAttribute('width',sheetW);i.setAttribute('height',sheetH);f.append(i);s.append(f);return s;
}
const people=LOOKS.map((l,i)=>{
  const [a,b]=l.x,e=document.createElement('div');e.className='m';e.dataset.i=i;e.setAttribute('role','img');e.setAttribute('aria-label',l.nome+' '+l.cor);
  e.append(crop(MODELS,a,Y0,b-a,Y1-Y0,DIM.m[0],DIM.m[1]));line.append(e);
  return{e,r:(b-a)/(Y1-Y0),f:'',o:''};
});
const cards=ITEMS.map((it,i)=>{
  const [a,b,c,d]=it.box,e=document.createElement('article');e.className='card'+(i%2?' alt':'');
  e.innerHTML=`<button class="fav" aria-pressed="false" aria-label="Salvar ${esc(it.name)}"><svg viewBox="0 0 24 24"><path d="M12 20S3.5 15 3.5 9A4.6 4.6 0 0 1 12 6.6 4.6 4.6 0 0 1 20.5 9C20.5 15 12 20 12 20Z"/></svg></button><span class="shot" role="img" aria-label="${esc(it.name+' '+it.sub)}"></span><div class="meta"><h3 class="wide">${esc(it.name)}</h3><span>${esc(it.sub)}</span><a class="add" href="${esc(it.wa)}" target="_blank" rel="noopener" aria-label="Pedir pelo WhatsApp: ${esc(it.name)}"></a></div>`;
  e.querySelector('.shot').append(crop(PIECES,a,c,b-a,d-c,DIM.p[0],DIM.p[1]));rail.append(e);return e;
});
for(let i=0;i<=N;i++){const b=document.createElement('b');b.textContent=String(FIRST+i%N).padStart(2,'0');roll.append(b)}
rail.addEventListener('click',e=>{
  const f=e.target.closest('.fav');if(f)f.setAttribute('aria-pressed',f.getAttribute('aria-pressed')!=='true');
});

let W=0,H=0,base=0,cardS=0,side=false,dirty=true,p=0,target=0,last=0,cur=-1;
function size(){
  W=stage.clientWidth;H=stage.clientHeight;base=H*1.2;side=innerWidth<=820;
  people.forEach(m=>{m.e.style.width=base*m.r+'px';m.e.style.height=base+'px'});
  cardS=side?160:rail.clientHeight/3;
  cards.forEach(c=>c.style.height=side?'100%':cardS+'px');
  dirty=true;
}
addEventListener('resize',size);

function paint(){
  people.forEach((m,i)=>{
    let d=wrap(i-p,N);if(d>N-1)d-=N;
    const k=clamp(d+1,0,6),a=Math.floor(k),b=Math.min(6,a+1),t=k-a,mix=A=>A[a]+(A[b]-A[a])*t;
    const h=mix(KH)*H,s=h/base,w=h*m.r,x=mix(KX)*W-w/2,y=mix(KF)*H-h;
    m.e.style.transform=`translate3d(${x.toFixed(1)}px,${y.toFixed(1)}px,0) scale(${s.toFixed(4)})`;
    const f=mix(KB)/s,fs=f<.2?'none':`blur(${f.toFixed(1)}px)`,o=mix(KO).toFixed(3);
    if(fs!==m.f){m.f=fs;m.e.style.filter=fs}
    if(o!==m.o){m.o=o;m.e.style.opacity=o}
    m.e.style.zIndex=100-Math.round(d*10);
  });
  const all=cardS*ITEMS.length;
  cards.forEach((c,i)=>{
    let y=wrap(i*cardS-p*2*cardS,all);if(y>all-cardS)y-=all;
    c.style.transform=side?`translate3d(${y.toFixed(1)}px,0,0)`:`translate3d(0,${y.toFixed(1)}px,0)`;
  });
  roll.style.transform=`translate3d(0,${(-wrap(p,N)*roll.firstChild.offsetHeight).toFixed(1)}px,0)`;
  const n=wrap(Math.round(p),N);
  if(n!==cur){cur=n;shop.href=LOOKS[n].wa}
}

function frame(now){
  const dt=Math.min(50,now-last)||16;last=now;
  const was=p;
  if(calm)p=target;else p+=(target-p)*(1-Math.exp(-dt*.0072));
  if(Math.abs(target-p)<.0004)p=target;
  if(p!==was||dirty){dirty=false;paint()}
  cx+=(mx-cx)*.32;cy+=(my-cy)*.32;
  ring.style.transform=`translate3d(${cx.toFixed(1)}px,${cy.toFixed(1)}px,0)`;
}

let mx=0,my=0,cx=0,cy=0,down=false,sx=0,st=0,moved=0,wheelT=0;
const PULL=()=>Math.max(150,W*.2);
stage.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse')ring.classList.add('show')});
stage.addEventListener('pointerleave',()=>ring.classList.remove('show'));
stage.addEventListener('pointermove',e=>{
  const r=stage.getBoundingClientRect();mx=e.clientX-r.left;my=e.clientY-r.top;
  if(!down)return;
  const dx=e.clientX-sx;moved=Math.max(moved,Math.abs(dx));target=st+dx/PULL();
});
stage.addEventListener('pointerdown',e=>{
  if(e.target.closest('a'))return;
  down=true;sx=e.clientX;st=target;moved=0;stage.setPointerCapture(e.pointerId);ring.classList.add('drag');
});
function release(e){
  if(!down)return;down=false;ring.classList.remove('drag');
  if(moved<6){
    const hit=document.elementsFromPoint(e.clientX,e.clientY).find(x=>x.classList&&x.classList.contains('m'));
    if(hit){let d=wrap(+hit.dataset.i-target,N);d=Math.round(d);if(d>0&&d<N)target=Math.round(target)+d}
  }else target=Math.round(target);
}
stage.addEventListener('pointerup',release);stage.addEventListener('pointercancel',release);
function roda(e){
  e.preventDefault();target+=clamp(e.deltaY+e.deltaX,-120,120)/420;
  clearTimeout(wheelT);wheelT=setTimeout(()=>{target=Math.round(target)},150);
}
stage.addEventListener('wheel',roda,{passive:false});
rail.addEventListener('wheel',roda,{passive:false});
// o trilho de produtos também é arrastável (vertical no desktop, horizontal no celular) e o look acompanha
let rd=false,rs=0,rt=0,rm=0,rid=0;
rail.addEventListener('pointerdown',e=>{rd=true;rm=0;rid=e.pointerId;rs=side?e.clientX:e.clientY;rt=target});
rail.addEventListener('pointermove',e=>{
  if(!rd||e.pointerId!==rid)return;
  const d=(side?e.clientX:e.clientY)-rs;rm=Math.max(rm,Math.abs(d));
  if(rm>6){if(!rail.hasPointerCapture(rid))rail.setPointerCapture(rid);target=rt-d/(2*cardS)}
});
function soltaRail(){if(!rd)return;rd=false;if(rm>6)target=Math.round(target)}
rail.addEventListener('pointerup',soltaRail);rail.addEventListener('pointercancel',soltaRail);
rail.addEventListener('click',e=>{if(rm>6){e.preventDefault();e.stopPropagation();rm=0}},true);
addEventListener('keydown',e=>{
  if(['ArrowRight','ArrowDown'].includes(e.key)){e.preventDefault();target=Math.round(target)+1}
  if(['ArrowLeft','ArrowUp'].includes(e.key)){e.preventDefault();target=Math.round(target)-1}
});

function loop(t){frame(t);requestAnimationFrame(loop)}
Promise.all([MODELS,PIECES].map(u=>{const i=new Image;i.src=u;return i.decode().catch(()=>{})})).then(()=>document.fonts.ready).then(()=>{
  size();paint();$('wait').classList.add('gone');
});
size();requestAnimationFrame(loop);
</script>
</body>
</html>
