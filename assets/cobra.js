// The artwork is 1921 × 819. Work only in the rectangle around the raised cobra.
(() => {
  const grove = document.querySelector('.grove');
  if (!grove || !window.Path2D || !window.ResizeObserver) return;
  const canvas = grove.querySelector('canvas');
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  const source = new Image();
  source.onload = prepare;
  source.src = new URL('../images/gateway-scene.webp', document.currentScript.src).href;

  function prepare() {
    const w = canvas.width, h = canvas.height;
    const layer = () => document.createElement('canvas');
    function surface() {
      const c = layer();
      c.width = w;
      c.height = h;
      return c.getContext('2d');
    }
    const photo = surface(), plate = surface(), snake = surface();
    photo.drawImage(source, 1280, 80, w, h, 0, 0, w, h);
    const outline = new Path2D(
      'M152 405 C152 353 183 322 185 257 C185 208 167 153 166 111 ' +
      'C147 102 124 104 117 89 L103 97 Q99 100 97 114 L89 137 L87 136 L92 123 L78 130 L90 123 ' +
      'Q94 119 95 109 Q96 95 104 92 L113 86 Q103 61 123 53 Q133 49 161 46 ' +
      'Q170 43 182 48 Q224 48 244 70 Q312 95 318 168 ' +
      'C325 239 248 294 237 356 Q230 380 234 405 Z'
    );
    // Leave the photographed tongue in the background mask only.
    snake.clip(outline);
    snake.clip(new Path2D('M0 0 H440 V570 H0 V145 H108 L117 89 L113 85 H0 Z'));
    snake.drawImage(photo.canvas,0,0);
    // Fill the narrow areas revealed behind the moving silhouette with nearby foliage.
    plate.drawImage(photo.canvas,0,0);
    plate.save();
    const background = surface();
    // Blend the grove's light and shade across the space behind the hood.
    const shade = background.createLinearGradient(0,30,0,410);
    for (const [stop,color] of [[0,'#8b8555'],[.22,'#897a50'],[.55,'#454938'],[.84,'#313529'],[1,'#50472c']]) {
      shade.addColorStop(stop,color);
    }
    background.fillStyle = shade;
    background.fillRect(0,0,w,h);
    const mask = surface();
    // Feather once using ordinary canvas strokes, including on mobile browsers
    // that silently ignore CanvasRenderingContext2D.filter. Each narrower stroke
    // raises the accumulated alpha to the next point on a smooth falloff.
    mask.lineJoin = 'round';
    let opacity = 0;
    for (let radius = 38; radius >= 3; radius--) {
      const u = (39 - radius) / 36;
      const target = u*u*(3-2*u);
      mask.globalAlpha = (target-opacity)/(1-opacity);
      mask.lineWidth = radius*2;
      mask.stroke(outline);
      opacity = target;
    }
    mask.globalAlpha = 1;
    mask.fill(outline);
    background.globalCompositeOperation = 'destination-in';
    background.drawImage(mask.canvas,0,0);
    plate.drawImage(background.canvas,0,0);
    plate.restore();
    // Keep the base, coils and foreground exactly as photographed.
    const base = plate.createLinearGradient(0,364,0,402);
    base.addColorStop(0,'transparent');
    base.addColorStop(1,'#fff');
    const foreground = surface();
    foreground.fillStyle = base;
    foreground.fillRect(0,0,w,h);
    foreground.globalCompositeOperation = 'source-in';
    foreground.drawImage(photo.canvas,0,0);
    plate.drawImage(foreground.canvas,0,0);

    // Separate the overlapping coils in depth order. The lower edge rests on the rock.
    const coils = layer();
    coils.width = 801;
    coils.height = 310;
    const body = coils.getContext('2d');
    grove.append(coils);
    function bodyPart(path) {
      const part = layer();
      part.width = coils.width;
      part.height = coils.height;
      const brush = part.getContext('2d');
      brush.clip(new Path2D(path));
      brush.drawImage(source,1120,420,801,310,0,0,801,310);
      return part;
    }
    const rear = bodyPart(
      'M79 201 C76 146 147 138 316 110 L401 100 Q551 85 647 111 ' +
      'Q680 123 694 160 L663 182 L587 151 Q514 162 425 144 ' +
      'L334 161 Q240 181 149 186 L98 210 Z');
    const chest = bodyPart(
      'M312 63 L393 63 Q397 137 474 151 L522 162 L353 175 Q313 144 312 63 Z');
    const front = bodyPart(
      'M79 188 C83 170 94 162 107 157 C96 198 192 185 293 172 ' +
      'C417 164 642 162 654 113 Q720 146 696 199 ' +
      'C668 249 405 238 302 235 C191 248 70 278 79 188 Z');
    // Use the original bright scale edges as a reflection map. No pixel reads
    // are needed, so the same effect works in the offline preview.
    function scaleMap(part, patches) {
      const map = layer();
      map.width = part.width;
      map.height = part.height;
      const paint = map.getContext('2d');
      for (const [x,y,rx,ry,angle] of patches) {
        paint.save();
        paint.translate(x,y);
        paint.rotate(angle);
        paint.scale(rx,ry);
        const falloff = paint.createRadialGradient(0,0,0,0,0,1);
        falloff.addColorStop(0,'#fff');
        falloff.addColorStop(.5,'#ffffff99');
        falloff.addColorStop(1,'transparent');
        paint.fillStyle = falloff;
        paint.fillRect(-1,-1,2,2);
        paint.restore();
      }
      paint.globalCompositeOperation = 'source-in';
      paint.filter = 'contrast(145%) brightness(116%)';
      paint.drawImage(part,0,0);
      return map;
    }
    const sheen = new Map([
      [snake.canvas,scaleMap(snake.canvas,[[233,249,32,97,.39],[190,355,27,88,.28],[270,233,20,78,.42]])],
      [chest,scaleMap(chest,[[344,87,29,96,-.19],[398,134,20,56,-.65]])],
      [rear,scaleMap(rear,[[232,141,115,25,-.16],[536,118,129,25,.01]])],
      [front,scaleMap(front,[[213,204,102,27,-.12],[406,192,143,32,-.05],[597,179,107,36,-.29]])]
    ]);
    function reflect(brush,part,level,dx,dy,top=0,height=part.height) {
      if (level < .01) return;
      brush.save();
      brush.globalCompositeOperation = 'screen';
      brush.globalAlpha = level;
      brush.drawImage(sheen.get(part),0,top,part.width,height,dx,top+dy,part.width,height);
      brush.restore();
    }
    function breathe(lift) {
      body.clearRect(0,0,801,310);
      function expand(part, anchor, amount, glide, light, direction) {
        // The highlight rolls a fraction of a scale as the surface turns.
        body.setTransform(1,0,glide,1+amount,-anchor*glide,-anchor*amount);
        body.drawImage(part,0,0);
        reflect(body,part,.39*light,direction*1.6*light,-1.15*light);
      }
      // Let the chest lead, then let the weight settle through the two loops.
      expand(rear,186,.039 * lift(.42), .019 * lift(.65),lift(.54),1);
      expand(chest,63,-.037 * lift(0), .027 * lift(.15),lift(.1),1);
      expand(front,237,.047 * lift(.87), -.024 * lift(1.1),lift(.98),-1);
      body.resetTransform();
    }

    // Each wick is fixed at its base. The two central brass finials stay still.
    const lamps = layer();
    lamps.width = 280;
    lamps.height = 132;
    const fire = lamps.getContext('2d');
    grove.append(lamps);
    const wicks = [[41,125,31,17],[160,124,30,17],[190,170,13,10],[247,169,15,10]];
    let lampsInFrame = false;
    function flicker(t) {
      if (!lampsInFrame) return;
      fire.clearRect(0,0,lamps.width,lamps.height);
      for (const [x,y,height,width] of wicks) {
        const time = t - x * .0017;
        const breeze = .095*Math.sin(time*2.7) + .05*Math.sin(time*5.3 + .8);
        const flutter = Math.sin(11*time+x) + .4*Math.sin(18*time-x);
        const tilt = breeze + .026*flutter;
        const stretch = 1 + .025*flutter - .32*Math.abs(tilt);
        fire.save();
        fire.translate(x,y-60);
        // Fade the edge of each moving patch into the original pool of light.
        const mask = fire.createRadialGradient(0,-height*.54,0,0,-height*.54,height);
        mask.addColorStop(0,'#fff');
        mask.addColorStop(.54,'#fff');
        mask.addColorStop(.85,'transparent');
        fire.scale(width*1.22/height,1);
        fire.fillStyle = mask;
        fire.fillRect(-height,-height*1.5,height,height*1.5);
        fire.fillRect(0,-height*1.5,height,height*1.5);
        fire.restore();
        fire.save();
        fire.beginPath();
        fire.rect(x-width*1.1,y-60-height*1.45,width*2.2,height*1.45);
        fire.clip();
        fire.globalCompositeOperation = 'source-in';
        fire.translate(x,y-60);
        fire.transform(1,0,-tilt,stretch,0,0);
        fire.drawImage(source,-x,395-y);
        fire.restore();
      }
    }

    // Small overlapping groups of leaves pivot around their stems. The soft
    // edges stop well short of the shrine, the cobra and the tree trunks.
    function branch(x,y,w,h,stemX,stemY,strength) {
      const tile = layer();
      tile.width = w;
      tile.height = h;
      const brush = tile.getContext('2d');
      const texture = layer();
      texture.width = w+32;
      texture.height = h+32;
      texture.getContext('2d').drawImage(source,16-x,16-y);
      const edge = brush.createRadialGradient(0,0,.56,0,0,1);
      edge.addColorStop(0,'#fff');
      edge.addColorStop(1,'transparent');
      grove.insertBefore(tile,canvas);
      return {tile,x,y,move(t) {
        if (tile.offsetLeft + tile.offsetWidth < 0 || tile.offsetLeft > grove.clientWidth) return;
        const local = t - x*.0013;
        const wind = .58*Math.sin(local*1.7) + .26*Math.sin(local*3.1+.5)
                    + .12*Math.sin(local*5.8+y);
        brush.clearRect(0,0,w,h);
        brush.save();
        brush.translate(w/2,h/2);
        brush.scale(w/2,h/2);
        brush.fillStyle = edge;
        brush.fillRect(-1,-1,2,2);
        brush.restore();
        brush.save();
        brush.globalCompositeOperation = 'source-in';
        brush.translate(stemX,stemY);
        brush.rotate(strength*wind);
        brush.drawImage(texture,-stemX-16,-stemY-16);
        brush.restore();
      }};
    }
    const canopy = [
      branch(-54,10,246,236,58,44,-.028),
      branch(48,150,244,248,40,24,-.023),
      branch(910,-75,216,212,135,36,.022),
      branch(1100,-54,218,214,132,39,.036),
      branch(1402,-62,180,170,130,35,.042),
      branch(1562,5,174,218,152,28,.039),
      branch(1720,-16,133,211,97,37,.034)
    ];

    function align() {
      const scale = Math.max(grove.clientWidth/source.width,grove.clientHeight/source.height);
      const x = parseFloat(getComputedStyle(grove).backgroundPositionX)/100;
      function place(part, left, top) {
        part.style.left = (grove.clientWidth-source.width*scale)*x + left*scale + 'px';
        part.style.top = (grove.clientHeight-source.height*scale)/2 + top*scale + 'px';
        part.style.width = part.width*scale + 'px';
        part.style.height = part.height*scale + 'px';
      }
      canopy.forEach(({tile,x,y}) => place(tile,x,y));
      place(canvas,1280,80);
      place(coils,1120,420);
      place(lamps,0,455);
      lampsInFrame = lamps.offsetLeft + lamps.offsetWidth > 0;
    }
    new ResizeObserver(align).observe(grove);
    align();

    // Short, uneven flicks with a pause between groups. Coordinates follow the jaw.
    function flick(t) {
      const cycle = t % 9.7;
      const start = cycle < 3.6 ? .75 : cycle < 6.3 ? 3.6 : 6.3;
      const u = (cycle - start) / (start === 3.6 ? .55 : .79);
      if (u <= 0 || u >= 1) return;
      const edge = Math.min(1, u / .29, (1-u) / .34);
      const reach = edge * edge * (3-2*edge);
      const wave = Math.sin(u * Math.PI * 4);
      const length = reach * (1 - .12 * Math.sin(u * Math.PI * 2) ** 2);
      const bend = length * (4 * wave - 2);
      const x = -25 * length + bend, y = 35 * length;
      ctx.save();
      ctx.translate(119,85);
      ctx.rotate(.09 * wave);
      const red = ctx.createLinearGradient(0,0,-24,36);
      red.addColorStop(0,'#590814');
      red.addColorStop(.42,'#be2425');
      red.addColorStop(1,'#66121a');
      ctx.fillStyle = red;
      ctx.beginPath();
      ctx.moveTo(-1,-2);
      ctx.bezierCurveTo(-25*length,10*length-2,x+3,y-13*length,x-1,y);
      // The two tips spread as they emerge.
      ctx.quadraticCurveTo(x-4*length,y+5*length,x-16*length,y+(9+3*wave)*length);
      ctx.quadraticCurveTo(x-6*length,y+8*length,x,y+2*length);
      ctx.quadraticCurveTo(x,y+8*length,x-(6-wave*3)*length,y+18*length);
      ctx.quadraticCurveTo(x+1,y+10*length,x+1,y);
      ctx.bezierCurveTo(x+6,y-13*length,-22*length,10*length+3,1,2);
      ctx.closePath();
      ctx.fill();
      ctx.strokeStyle = '#ff9880';
      ctx.lineWidth = .75;
      ctx.beginPath();
      ctx.moveTo(-1,-1);
      ctx.bezierCurveTo(-24*length,10*length-1,x+3,y-13*length,x,y);
      ctx.stroke();
      ctx.restore();
    }

    function eyeReflection(t) {
      // A passing shadow briefly obscures the reflection on the transparent eye scale.
      const cycle = t % 13.6;
      const distance = Math.min(Math.abs(cycle-2.4),Math.abs(cycle-8.65));
      if (distance > .22) return;
      const amount = .5 + .5*Math.cos(Math.PI*distance/.22);
      ctx.save();
      ctx.translate(166,59);
      ctx.rotate(-.32);
      ctx.beginPath();
      ctx.ellipse(0,0,8.4,7.1,0,0,Math.PI*2);
      ctx.clip();
      ctx.globalAlpha = amount;
      const shade = ctx.createLinearGradient(0,-7,0,7);
      shade.addColorStop(0,'#372413');
      shade.addColorStop(.46,'#825426');
      shade.addColorStop(.52,'#281708');
      shade.addColorStop(1,'#96642e');
      ctx.fillStyle = shade;
      ctx.fillRect(-9,-8,18,8*amount);
      ctx.fillRect(-9,8*(1-amount),18,8);
      ctx.restore();
    }

    function draw(t) {
      const phase = t * Math.PI * 2 / 7.8;
      const breath = t * Math.PI * 2 / 5.6 + .14 * Math.sin(t * .8);
      const lift = delay => .5 - .5 * Math.cos(breath - delay);
      const lean = Math.sin(phase) * .057 + Math.sin(phase*2) * .005;
      ctx.drawImage(plate.canvas,0,0);
      ctx.save();
      // Accumulate joint rotations from the fixed base. The hood and head stay rigid.
      const joints = [[193,403],[195,370],[204,337],[220,304],[237,271],[247,238],[250,205],[247,172]];
      for (let i=0; i<joints.length; i++) {
        const [x,y] = joints[i];
        const angle = i === joints.length-1 ? -.025*Math.sin(phase-.28) : lean/7;
        ctx.translate(x,y);
        ctx.rotate(angle);
        ctx.translate(-x,-y);
        const top = joints[i+1]?.[1] || 0;
        ctx.drawImage(snake.canvas,0,top,w,y-top+2,0,top,w,y-top+2);
        const light = lift(.1 + i*.055);
        reflect(ctx,snake.canvas,.31*light,1.2*light,0,top,y-top);
      }
      eyeReflection(t);
      flick(t);
      flicker(t);
      breathe(lift);
      canopy.forEach(group => group.move(t));
      ctx.restore();
    }
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let visible = false, frame, last = 0, elapsed = 0;
    function tick(now) {
      if (now-last >= 32) {
        elapsed += Math.min(60,now-last);
        last = now;
        draw(elapsed/1000);
      }
      frame = requestAnimationFrame(tick);
    }
    function sync() {
      cancelAnimationFrame(frame);
      canopy.forEach(({tile}) => tile.style.display = reduced.matches ? "none" : "block");
      lamps.style.display = coils.style.display = canvas.style.display = reduced.matches ? 'none' : 'block';
      if (visible && !document.hidden && !reduced.matches) {
        last = performance.now();
        frame = requestAnimationFrame(tick);
      }
    }
    new IntersectionObserver(([entry]) => {visible=entry.isIntersecting; sync();}).observe(grove);
    reduced.addEventListener('change',sync);
    document.addEventListener('visibilitychange',sync);
    sync();
  }
})();
