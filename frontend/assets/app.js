const $ = (s)=>document.querySelector(s);
const $$ = (s)=>document.querySelectorAll(s);

const state = { editing:false };

async function api(method, url, data){
  const opts = { method, headers:{ 'Content-Type':'application/json' } };
  if(data) opts.body = JSON.stringify(data);
  const res = await fetch(url, opts);
  if(!res.ok) throw new Error(await res.text());
  return await res.json();
}

async function load(q=""){
  const params = q? `?q=${encodeURIComponent(q)}`:"";
  const list = await api('GET', `${window.API_BASE}${params}`);
  const tbody = $('#tabla tbody');
  tbody.innerHTML = '';
  list.forEach(row=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${row.id}</td>
      <td>${row.nombre}</td>
      <td>${row.tipo}</td>
      <td>${row.telefono||''}</td>
      <td>${row.direccion||''}</td>
      <td><span class="badge ${row.estado==='activo'?'ok':'off'}">${row.estado}</span></td>
      <td class="actions-col">
        <button class="btn-icon" data-edit="${row.id}">Editar</button>
        <button class="btn-icon" data-del="${row.id}">Eliminar</button>
      </td>`;
    tbody.appendChild(tr);
  });
}

function fillForm(data){
  $('#id').value = data?.id||'';
  $('#nombre').value = data?.nombre||'';
  $('#tipo').value = data?.tipo||'Banco';
  $('#telefono').value = data?.telefono||'';
  $('#direccion').value = data?.direccion||'';
  $('#estado').value = data?.estado||'activo';
}

$('#financieraForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const payload = {
    nombre: $('#nombre').value.trim(),
    tipo: $('#tipo').value,
    telefono: $('#telefono').value.trim(),
    direccion: $('#direccion').value.trim(),
    estado: $('#estado').value
  };
  const id = $('#id').value;
  if(id){
    await api('PUT', `${window.API_BASE}?id=${id}`, payload);
  }else{
    await api('POST', window.API_BASE, payload);
  }
  fillForm({});
  await load($('#buscar').value.trim());
});

$('#resetBtn').addEventListener('click', ()=>fillForm({}));

$('#buscar').addEventListener('input', (e)=>{
  load(e.target.value.trim());
});

$('#tabla').addEventListener('click', async (e)=>{
  const editId = e.target.getAttribute('data-edit');
  const delId = e.target.getAttribute('data-del');
  if(editId){
    const row = await api('GET', `${window.API_BASE}?id=${editId}`);
    fillForm(row);
    window.scrollTo({ top:0, behavior:'smooth' });
  }
  if(delId){
    if(confirm('¿Eliminar registro?')){
      await api('DELETE', `${window.API_BASE}?id=${delId}`);
      await load($('#buscar').value.trim());
    }
  }
});

load();
