const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require.resolve('../public/assets/js/kept-appearance.js'), 'utf8');
function harness() {
    const events={}, files={}, images=[], values={}, error={hidden:true,textContent:''}, revoked=[];
    const input={files:[],value:'',addEventListener(name,fn){files[name]=fn;}};
    const form={elements:{theme:{value:'light'},intensity:{value:100},blur:{value:0},wallpaper:input},
        addEventListener(name,fn){events[name]=fn;},querySelector(selector){return selector==='[data-wallpaper-error]'?error:selector==='[data-wallpaper-preview]'?{style:{setProperty(){}}}:selector.includes('output')?{}:{addEventListener(){}};}};
    const document={documentElement:{dataset:{},style:{setProperty(key,value){values[key]=value;}}},getElementById(){return{textContent:JSON.stringify({theme:'light',intensity:100,blur:0,wallpaper:'/saved.webp'})};},querySelector(){return form;},addEventListener(name,fn){if(name==='DOMContentLoaded')fn();}};
    vm.runInNewContext(source,{document,matchMedia(){return{matches:false,addEventListener(){}};},Image:class{constructor(){images.push(this);}},URL:{createObjectURL(){return 'blob:test-'+images.length;},revokeObjectURL(url){revoked.push(url);}}});
    return {images,values,error,revoked,select(file){input.files=[file];input.value='selected';files.change();},submit(){let prevented=false;events.submit({preventDefault(){prevented=true;},submitter:{value:'save'}});return prevented;}};
}
test('oversized and unsupported wallpapers preserve the previous preview',()=>{
    const ui=harness();ui.select({type:'image/png',size:20*1024*1024+1});
    assert.equal(ui.error.textContent,'The image exceeds the maximum file size of 20 MB.');
    assert.equal(ui.values['--kept-wallpaper'],'url("/saved.webp")');assert.equal(ui.images.length,0);
    ui.select({type:'image/gif',size:100});assert.match(ui.error.textContent,/JPG, PNG or WebP/);
    assert.equal(ui.values['--kept-wallpaper'],'url("/saved.webp")');
});
test('a corrupt image cannot replace the saved wallpaper and pending checks block upload',()=>{
    const ui=harness();ui.select({type:'image/png',size:100});assert.equal(ui.submit(),true);
    ui.images[0].onerror();assert.match(ui.error.textContent,/valid JPG/);
    assert.equal(ui.values['--kept-wallpaper'],'url("/saved.webp")');assert.equal(ui.submit(),false);
});
test('valid twenty MB images preview only after decoding, stale image callbacks are ignored',()=>{
    const ui=harness();ui.select({type:'image/jpeg',size:20*1024*1024});
    ui.select({type:'image/webp',size:100});
    Object.assign(ui.images[1],{naturalWidth:1600,naturalHeight:900});ui.images[1].onload();
    assert.equal(ui.values['--kept-wallpaper'],'url("blob:test-1")');assert.equal(ui.error.hidden,true);
    ui.images[0].onerror();assert.equal(ui.error.hidden,true);assert.equal(ui.values['--kept-wallpaper'],'url("blob:test-1")');
});
