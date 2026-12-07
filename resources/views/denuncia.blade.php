<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Canal de Denúncia | Associação Beneficente Kairós</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
  :root {
    --tp-ff-phenomena: 'Phenomena';
    --tp-ff-akrobat: 'Akrobat';

    --tp-kairos-primaria: #00a1d4;
    --tp-kairos-secundaria: #fcc40d;
    --tp-kairos-terciaria: #d9263f;

    --tp-kairos-white: #fff;
    --tp-kairos-black: #222;

    --tp-kairos-suporte-1: #88be37;
    --tp-kairos-suporte-2: #8065aa;
    --tp-kairos-suporte-3: #eb5c21;
    --tp-kairos-suporte-4: #f4f5f9;
    --tp-kairos-suporte-5: #104688;
    --tp-kairos-suporte-6: #006FB2;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    background: var(--tp-kairos-white);
    font-family: var(--tp-ff-akrobat), Arial, sans-serif;
    color: var(--tp-kairos-black);
    line-height: 1.5;
  }

  .wrap {
    max-width: 900px;
    margin: 0 auto;
    padding: 56px 24px 80px;
  }

  h1 {
    font-family: var(--tp-ff-phenomena), Arial, sans-serif;
    color: var(--tp-kairos-suporte-5);
    font-size: 46px;
    font-weight: 700;
    margin: 18px 0 12px;
    text-align: center;
  }

  .eyebrow-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
  }

  .logo-mark {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: conic-gradient(
      from 210deg,
      var(--tp-kairos-terciaria) 0deg 90deg,
      var(--tp-kairos-secundaria) 90deg 210deg,
      var(--tp-kairos-suporte-5) 210deg 360deg
    );
    flex-shrink: 0;
  }

  .logo-text {
    font-family: var(--tp-ff-phenomena), Arial, sans-serif;
    font-weight: 700;
    color: var(--tp-kairos-suporte-5);
    font-size: 15px;
    line-height: 1.1;
  }

  .intro {
    font-size: 16px;
    color: var(--tp-kairos-black);
    max-width: 620px;
    margin: 0 auto 24px;
    text-align: center;
  }

  .notice {
    margin-top: 14px;
    background: #fff6e2;
    border: 1px solid #f0d99a;
    color: #6b5416;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 15px;
  }

  .notice strong {
    color: #4d3c0e;
  }

  .card {
    margin-top: 34px;
    background: var(--tp-kairos-white);
    border-radius: 18px;
    box-shadow:
      0 1px 2px rgba(16, 40, 70, 0.04),
      0 12px 30px rgba(16, 40, 70, 0.06);
    padding: 40px;
  }

  fieldset {
    border: none;
    padding: 0;
    margin: 0 0 35px;
  }

  legend {
    font-family: var(--tp-ff-phenomena), Arial, sans-serif;
    font-size: 20px;
    color: var(--tp-kairos-suporte-5);
    font-weight: 600;
    padding: 0;
    margin-bottom: 6px;
  }

  .section-sub {
    font-size: 16px;
    color: var(--tp-kairos-black);
    margin: 0 0 16px;
    opacity: 0.7;
  }

  /* Identificação */

  .identity-toggle {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .identity-option {
    flex: 1 1 240px;
    position: relative;
  }

  .identity-option input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
  }

  .identity-option label {
    display: flex;
    flex-direction: column;
    gap: 4px;
    border: 1.5px solid #d9e1e8;
    border-radius: 10px;
    padding: 16px 18px;
    cursor: pointer;
    background: var(--tp-kairos-suporte-4);
    transition:
      border-color 0.15s ease,
      background 0.15s ease,
      box-shadow 0.15s ease;
    height: 100%;
  }

  .identity-option label .opt-title {
    font-weight: 700;
    color: var(--tp-kairos-suporte-5);
    font-size: 15px;
  }

  .identity-option label .opt-desc {
    font-size: 13px;
    color: var(--tp-kairos-black);
    opacity: 0.7;
  }

  .identity-option input:checked + label {
    border-color: var(--tp-kairos-primaria);
    background: #eaf7fd;
    box-shadow: 0 0 0 3px rgba(0, 161, 212, 0.14);
  }

  .identity-option input:focus-visible + label {
    outline: 2px solid var(--tp-kairos-suporte-6);
    outline-offset: 2px;
  }

  /* Campos de identificação */

  .identify-fields {
    margin-top: 18px;
    display: none;
    border-top: 1px dashed #d9e1e8;
    padding-top: 20px;
  }

  .identify-fields.show {
    display: block;
  }

  .anon-banner {
    margin-top: 18px;
    display: none;
    align-items: flex-start;
    gap: 10px;
    background: #eef7ff;
    border: 1px solid #cfe7fa;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13.5px;
    color: var(--tp-kairos-suporte-5);
  }

  .anon-banner.show {
    display: flex;
  }

  /* Grid do formulário */

  .grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px 24px;
  }

  .grid.cols-3 {
    grid-template-columns: 1fr 1fr 1fr;
  }

  .field {
    display: flex;
    flex-direction: column;
  }

  .field.full {
    grid-column: 1 / -1;
  }

  label.field-label {
    font-size: 15px;
    font-weight: 600;
    color: var(--tp-kairos-black);
    margin-bottom: 7px;
  }

  .req {
    color: var(--tp-kairos-terciaria);
    margin-left: 2px;
  }

  .opt-tag {
    font-size: 12px;
    font-weight: 500;
    color: var(--tp-kairos-black);
    opacity: 0.65;
    margin-left: 6px;
  }

  /* Inputs */

  input[type="text"],
  input[type="email"],
  input[type="tel"],
  select,
  textarea {
    font-family: var(--tp-ff-akrobat), Arial, sans-serif;
    font-size: 14.5px;
    padding: 12px 14px;
    border: 1.5px solid #d9e1e8;
    border-radius: 10px;
    background: var(--tp-kairos-suporte-4);
    color: var(--tp-kairos-black);
    width: 100%;
    transition:
      border-color 0.15s ease,
      box-shadow 0.15s ease;
  }

  textarea {
    resize: vertical;
    min-height: 130px;
    font-family: var(--tp-ff-akrobat), Arial, sans-serif;
  }

  input::placeholder,
  textarea::placeholder {
    color: #9aa7b8;
  }

  input:focus,
  select:focus,
  textarea:focus {
    outline: none;
    border-color: var(--tp-kairos-primaria);
    box-shadow: 0 0 0 3px rgba(0, 161, 212, 0.15);
  }

  /* Categorias */

  .cat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 16px;
  }

  .cat-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    border: 1.5px solid #d9e1e8;
    background: var(--tp-kairos-suporte-4);
    border-radius: 10px;
    padding: 11px 14px;
    cursor: pointer;
    transition:
      border-color 0.15s ease,
      background 0.15s ease;
  }

  .cat-item:has(input:checked) {
    border-color: var(--tp-kairos-primaria);
    background: #eaf7fd;
  }

  .cat-item input {
    margin-top: 3px;
    accent-color: var(--tp-kairos-suporte-6);
    width: 16px;
    height: 16px;
    flex-shrink: 0;
  }

  .cat-item span {
    font-size: 15px;
  }

  .other-cat-input {
    margin-top: 10px;
    display: none;
  }

  .other-cat-input.show {
    display: block;
  }

  /* Contador */

  .char-count {
    font-size: 12px;
    color: var(--tp-kairos-black);
    opacity: 0.65;
    text-align: right;
    margin-top: 6px;
  }

  /* Consentimento */

  .consent {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 30px 0 22px;
    font-size: 15px;
    color: var(--tp-kairos-black);
    opacity: 0.75;
  }

  .consent input {
    margin-top: 3px;
    width: 16px;
    height: 16px;
    accent-color: var(--tp-kairos-suporte-6);
    flex-shrink: 0;
  }

  .consent a {
    color: var(--tp-kairos-primaria);
    font-weight: 600;
    text-decoration: none;
  }

  .consent a:hover {
    text-decoration: underline;
  }

  /* Botão */

  button.submit {
    width: 100%;
    background: var(--tp-kairos-primaria);
    color: var(--tp-kairos-white);
    border: none;
    border-radius: 10px;
    padding: 15px;
    font-size: 16px;
    font-weight: 700;
    font-family: var(--tp-ff-akrobat), Arial, sans-serif;
    cursor: pointer;
    transition: background 0.15s ease;
  }

  button.submit:hover {
    background: var(--tp-kairos-suporte-6);
  }

  .req-note {
    font-size: 13px;
    color: var(--tp-kairos-black);
    opacity: 0.65;
    margin-top: 12px;
  }

  /* Responsivo */

  @media (max-width: 680px) {
    .wrap {
      padding: 32px 16px 60px;
    }

    h1 {
      font-size: 32px;
    }

    .card {
      padding: 24px 20px;
    }

    .grid,
    .grid.cols-3,
    .cat-grid {
      grid-template-columns: 1fr;
    }

    .identity-toggle {
      flex-direction: column;
    }
  }
</style>
</head>
<body>

<div class="wrap">


    @if(session('success'))
        <div class="notice">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
    <div class="notice" style="background: #ffeaea; border-color: #f1aaaa;">
        <strong>Verifique os seguintes campos:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

  <h1>Canal de Denúncia</h1>
  <p class="intro">Este espaço existe para que qualquer situação irregular envolvendo a Kairós possa ser relatada com segurança. Todas as denúncias são levadas a sério e tratadas com cuidado.</p>
  <div class="notice"><strong>Sua segurança em primeiro lugar:</strong> você pode enviar esta denúncia de forma totalmente anônima. Escolha abaixo se prefere se identificar ou não.</div>

  <form class="card" id="reportForm" method="POST" action="{{ route('denuncia.enviar') }}">
    @csrf

    <fieldset>
      <legend>Como você prefere enviar esta denúncia?</legend>
      <p class="section-sub">Você decide se quer se identificar. Nenhuma opção prejudica a análise do seu relato.</p>

      <div class="identity-toggle">
        <div class="identity-option">
          <input type="radio" name="identity" id="idAnon" value="anonimo" checked>
          <label for="idAnon">
            <span class="opt-title">Denúncia anônima</span>
            <span class="opt-desc">Não será pedido nenhum dado que possa te identificar.</span>
          </label>
        </div>
        <div class="identity-option">
          <input type="radio" name="identity" id="idKnown" value="identificado">
          <label for="idKnown">
            <span class="opt-title">Quero me identificar</span>
            <span class="opt-desc">Você deixa seu contato caso queira retorno sobre o caso.</span>
          </label>
        </div>
      </div>

      <div class="anon-banner" id="anonBanner">
        🔒 Sua denúncia será enviada sem nome, e-mail ou telefone. A equipe responsável não terá como identificar quem enviou.
      </div>

      <div class="identify-fields" id="identifyFields">
        <div class="grid">
          <div class="field">
            <label class="field-label" for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Maria da Silva">
          </div>
          <div class="field">
            <label class="field-label" for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="usuario@dominio.com">
          </div>
          <div class="field full">
            <label class="field-label" for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" placeholder="Ex: (11) 91234-5678">
          </div>
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Sobre você <span class="opt-tag">(opcional)</span></legend>
      <p class="section-sub">Nos ajuda a entender o contexto do relato, mesmo em denúncias anônimas.</p>
      <div class="grid">
        <div class="field">
          <label class="field-label" for="unidade">Isso se refere a uma unidade específica ou à Associação?</label>
          <select id="unidade" name="unidade">
            <option value="" selected>Selecione uma opção</option>
            <option value="associacao">Associação Beneficente Kairós (geral)</option>
            <option value="unidade-1">Unidade 1</option>
            <option value="unidade-2">Unidade 2</option>
            <option value="unidade-3">Unidade 3</option>
            <option value="nao-sei">Não sei / não tenho certeza</option>
          </select>
        </div>
        <div class="field">
          <label class="field-label" for="perfil">Qual é a sua relação com a Kairós?</label>
          <select id="perfil" name="perfil">
            <option value="" selected>Selecione uma opção</option>
            <option value="responsavel">Responsável por aluno(a)</option>
            <option value="aluno">Aluno(a)</option>
            <option value="educador">Educador(a) / funcionário(a)</option>
            <option value="ex-funcionario">Ex-funcionário(a)</option>
            <option value="vizinho">Vizinho(a) da unidade</option>
            <option value="voluntario">Voluntário(a) / apoiador(a)</option>
            <option value="outro">Outro</option>
          </select>
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>O que você está denunciando <span class="req">*</span></legend>
      <p class="section-sub">Selecione uma ou mais opções que descrevem a situação.</p>
      <div class="cat-grid" id="catGrid">
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="tratativa-criancas"><span>Tratativa inadequada com as crianças</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="alimentacao"><span>Alimentação</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="trabalho-insalubre"><span>Condição de trabalho insalubre</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="assedio-moral"><span>Assédio moral</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="assedio-sexual"><span>Assédio sexual</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="preconceito"><span>Preconceito no geral</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="uso-recursos"><span>Uso indevido de recursos ou doações</span></label>
        <label class="cat-item"><input type="checkbox" name="categoria[]" value="estrutura"><span>Estrutura física / segurança do local</span></label>
        <label class="cat-item" id="otherCatLabel"><input type="checkbox" name="categoria[]" value="outro" id="otherCatCheck"><span>Outro</span></label>
      </div>
      <div class="other-cat-input" id="otherCatInput">
        <input type="text" id="otherCatText" name="outra_categoria" placeholder="Descreva o tipo de ocorrência">
      </div>
    </fieldset>

    <fieldset>
      <legend>Descreva o que aconteceu <span class="req">*</span></legend>
      <div class="field full">
        <textarea id="descricao" name="descricao" maxlength="2000" placeholder="Conte o que aconteceu com o máximo de detalhes possível: quando, onde, quem esteve envolvido e qualquer outra informação relevante." required></textarea>
        <div class="char-count"><span id="charCount">0</span>/2000</div>
      </div>
    </fieldset>

    <label class="consent">
      <input type="checkbox" required>
      <span>Declaro que as informações fornecidas são verdadeiras, de acordo com o meu conhecimento, e concordo com as <a href="#">políticas de privacidade</a> e <a href="#">termos e condições</a>.</span>
    </label>

    <button type="submit" class="submit">Enviar denúncia</button>
    <p class="req-note">* Campos obrigatórios</p>
  </form>

</div>

<script>
  const identityRadios = document.querySelectorAll('input[name="identity"]');
  const identifyFields = document.getElementById('identifyFields');
  const anonBanner = document.getElementById('anonBanner');

  function updateIdentity(){
    const checked = document.querySelector('input[name="identity"]:checked').value;
    if(checked === 'identificado'){
      identifyFields.classList.add('show');
      anonBanner.classList.remove('show');
    } else {
      identifyFields.classList.remove('show');
      anonBanner.classList.add('show');
    }
  }
  identityRadios.forEach(r => r.addEventListener('change', updateIdentity));
  updateIdentity();

  const otherCatCheck = document.getElementById('otherCatCheck');
  const otherCatInput = document.getElementById('otherCatInput');
  otherCatCheck.addEventListener('change', () => {
    otherCatInput.classList.toggle('show', otherCatCheck.checked);
  });

  const descricao = document.getElementById('descricao');
  const charCount = document.getElementById('charCount');
  descricao.addEventListener('input', () => {
    charCount.textContent = descricao.value.length;
  });

</script>

</body>
</html>