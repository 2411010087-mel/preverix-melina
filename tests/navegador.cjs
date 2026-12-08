// Ejecutar únicamente sobre una instalación de ensayo recién sembrada.
const { chromium } = require(process.env.PLAYWRIGHT || 'playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
async function main() {
 const base = process.env.APP_URL;
 if (!base || process.env.ENSAYO_D3 !== '1') throw Error('Configure APP_URL y ENSAYO_D3=1 para una copia desechable.');
 const browser = await chromium.launch({executablePath:process.env.CHROME || undefined,headless:true});
 const page = await browser.newPage({viewport:{width:1280,height:900}});
 page.setDefaultTimeout(10000);
 const open = async query => {const res=await page.goto(base+query);assert.equal(res.status(),200);};
 const body = () => page.locator('body').innerText();
 try {
  if(process.env.FICHA_URL){
   await page.goto(process.env.FICHA_URL);
   await page.locator('[name=cliente]').selectOption('1');
   await page.getByRole('button',{name:'Crear expediente'}).click();
   await page.getByText('Cambios guardados.').waitFor();
   await page.getByLabel('Oferta',{exact:true}).fill('FRP / PRFV · ficha de ensayo');
   await page.getByRole('button',{name:'Guardar cambios'}).click();
   assert.equal(await page.getByLabel('Oferta',{exact:true}).inputValue(),'FRP / PRFV · ficha de ensayo');
   console.log('P1 OK · alta y edición de la ficha en la base de grabación.');
  }
  await open('?p=directorio');
  const antes=await page.locator('article').allTextContents();
  await open('?p=registro');
  await page.locator('[name=sujeto]').selectOption('cargo-1');
  await page.locator('[name=atributo]').fill('función');
  await page.locator('[name=valor]').fill('Ensayo');
  await page.locator('[name=fragmento_literal]').fill('Ensayo');
  await page.locator('[name=estado_evidencia]').selectOption('confirmado_cliente');
  await page.getByRole('button',{name:'Registrar afirmación'}).click();
  assert.equal(await page.locator('[name=fuente_id]').evaluate(el=>el.validity.valueMissing),true);
  await page.locator('form').evaluate(form=>form.noValidate=true);
  await page.getByRole('button',{name:'Registrar afirmación'}).click();
  await page.getByRole('alert').filter({hasText:'Seleccione una fuente'}).waitFor();
  if(process.env.PMA_URL){
   const url=new URL(process.env.PMA_URL);
   url.searchParams.set('route','/database/sql');
   url.searchParams.set('db',process.env.PMA_DB);
   await page.goto(url.toString(),{timeout:120000,waitUntil:'domcontentloaded'});
   const sql=fs.readFileSync(path.join(__dirname,'V1-phpMyAdmin.sql'),'utf8');
   await page.locator('#sqlquery').waitFor({state:'attached'});
   await page.evaluate(sql=>{
    const ta=document.querySelector('#sqlquery');
    const cm=ta.parentElement.querySelector('.CodeMirror');
    if(cm?.CodeMirror) {cm.CodeMirror.setValue(sql);cm.CodeMirror.save();}else ta.value=sql;
   },sql);
   await page.locator('#button_submit_query').click();
   await page.getByText(/Column 'fuente_id' cannot be null|columna 'fuente_id' no puede ser nula/i).first().waitFor();
   console.log('V1 SQL OK · phpMyAdmin devolvió 1048: fuente_id no admite NULL.');
  }
  await open('?p=directorio');assert.deepEqual(await page.locator('article').allTextContents(),antes);
  console.log('V1 P4 OK · HTML y servidor rechazaron el envío. Directorio idéntico antes y después.');
  await open('?p=detalle&tipo=cargo&id=1');
  assert.equal(await page.locator('dt').filter({hasText:'Título original'}).locator('+ dd').innerText(),'Procurement Superintendent');
  assert.equal(await page.locator('dt').filter({hasText:'Traducción'}).locator('+ dd').innerText(),'Superintendente de abastecimiento');
  console.log('V2 OK · título inglés y traducción española en campos distintos.');
  await open('?p=directorio');
  await page.locator('[name=estado_evidencia]').selectOption('validado_usuario');
  await page.getByRole('button',{name:'Filtrar'}).click();
  assert.match(await body(),/Sin titular/);assert.match(await body(),/Sin cargo conocido/);
  console.log('V3 OK · el filtro Validado por el usuario muestra ambos vínculos abiertos.');
  await open('?p=registro&corregir=4');
  const valor='Coordina la revisión de categorías';
  await page.locator('[name=valor]').fill(valor);
  await page.locator('[name=fragmento_literal]').fill(valor);
  await page.getByRole('button',{name:'Guardar nueva versión'}).click();
  await page.getByText('Cambios guardados.').waitFor();
  assert.match(await page.locator('article').filter({hasText:'Versión 2 · Actual'}).innerText(),new RegExp(valor));
  assert.match(await page.locator('article').filter({hasText:'Versión 1 · Histórica'}).innerText(),/Coordina el registro de categorías/);
  console.log('V4 OK · versión 2 actual y versión 1 histórica conservan sus propios valores.');
  await open('?p=directorio&familia_funcional=compras_bienes&nivel=jefatura');
  const hecho=page.locator('.hecho').filter({hasText:'Confirmado por el cliente'}).first();
  const sugerencia=page.locator('.propuesta').filter({hasText:'Sugerido por PREVERIX'}).first();
  assert(await hecho.isVisible() && await sugerencia.isVisible());
  assert.equal(await sugerencia.evaluate(el=>getComputedStyle(el).borderTopStyle),'dashed');
  assert.equal(await page.locator('article').count(),await page.locator('article .sim').count());
  console.log('V5 OK · ambos estados visibles, sugerencia con borde discontinuo y etiqueta Simulado en cada tarjeta.');
  await page.setViewportSize({width:375,height:812});
  for(const q of ['?p=ficha','?p=directorio','?p=detalle&tipo=cargo&id=1','?p=registro']){
   await open(q);assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));
  }
  console.log('Móvil OK · cuatro pantallas a 375 px sin desbordamiento horizontal.');
  await open('?p=registro&sujeto=persona-1');
  await page.locator('[name=atributo]').fill('nombre de práctica');
  await page.locator('[name=valor]').fill('Participante Ámbar');
  await page.locator('[name=fragmento_literal]').fill('Participante Ámbar');
  await page.locator('[name=fuente_id]').selectOption('5');
  await page.locator('[name=estado_evidencia]').selectOption('validado_usuario');
  await page.getByRole('button',{name:'Registrar afirmación'}).click();
  await page.getByText('Cambios guardados.').waitFor();
  console.log('P4 OK · alta de una afirmación independiente en P3.');
 } catch(error){console.error((await body().catch(()=>'' )).slice(-3000));throw error;} finally {await browser.close();}
}
main().catch(error=>{console.error(error);process.exitCode=1;});
