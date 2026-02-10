(function(window){'use strict';const BeabaDS={version:'1.0.0',config:{toastDuration:5000,animationDuration:300,breakpoints:{mobile:768,tablet:1024,desktop:1280}}};const Utils={select:(selector,parent=document)=>{return parent.querySelector(selector)},selectAll:(selector,parent=document)=>{return Array.from(parent.querySelectorAll(selector))},addClass:(element,className)=>{if(!element)return;element.classList.add(className)},removeClass:(element,className)=>{if(!element)return;element.classList.remove(className)},toggleClass:(element,className)=>{if(!element)return;element.classList.toggle(className)},hasClass:(element,className)=>{if(!element)return!1;return element.classList.contains(className)},isMobile:()=>{return window.innerWidth<BeabaDS.config.breakpoints.mobile},isTablet:()=>{return window.innerWidth>=BeabaDS.config.breakpoints.mobile&&window.innerWidth<BeabaDS.config.breakpoints.tablet},debounce:(func,wait=250)=>{let timeout;return function executedFunction(...args){const later=()=>{clearTimeout(timeout);func(...args)};clearTimeout(timeout);timeout=setTimeout(later,wait)}},throttle:(func,limit=250)=>{let inThrottle;return function(...args){if(!inThrottle){func.apply(this,args);inThrottle=!0;setTimeout(()=>inThrottle=!1,limit)}}}};const ThemeManager={init(){this.themeToggle=Utils.select('#themeToggle');this.themeIcon=Utils.select('#themeIcon');this.html=document.documentElement;if(this.themeToggle){this.setupEventListeners();this.loadSavedTheme()}},setupEventListeners(){this.themeToggle.addEventListener('click',()=>this.toggleTheme())},toggleTheme(){Utils.toggleClass(this.html,'dark');const isDark=Utils.hasClass(this.html,'dark');this.updateIcon(isDark);this.saveTheme(isDark?'dark':'light');this.dispatchThemeChange(isDark)},updateIcon(isDark){if(this.themeIcon){this.themeIcon.textContent=isDark?'☀️':'🌙'}},saveTheme(theme){try{localStorage.setItem('beaba-theme',theme)}catch(e){console.warn('Não foi possível salvar o tema:',e)}},loadSavedTheme(){try{const savedTheme=localStorage.getItem('beaba-theme');if(savedTheme==='dark'){Utils.addClass(this.html,'dark');this.updateIcon(!0)}}catch(e){console.warn('Não foi possível carregar o tema:',e)}},dispatchThemeChange(isDark){const event=new CustomEvent('beaba:themeChange',{detail:{theme:isDark?'dark':'light'}});document.dispatchEvent(event)}};const Navigation={init(){this.navLinks=Utils.selectAll('.nav-link');this.sections=Utils.selectAll('.section');this.sidebar=Utils.select('#sidebar');this.mobileMenuBtn=Utils.select('#mobileMenuBtn');if(this.navLinks.length>0){this.setupScrollSpy();this.setupSmoothScroll()}
if(this.sidebar&&this.mobileMenuBtn){this.setupMobileMenu()}},setupScrollSpy(){const handleScroll=Utils.throttle(()=>{this.updateActiveNav()},100);window.addEventListener('scroll',handleScroll);window.addEventListener('load',()=>this.updateActiveNav())},updateActiveNav(){let currentSection='';const scrollPos=window.pageYOffset;this.sections.forEach(section=>{const sectionTop=section.offsetTop-100;const sectionHeight=section.clientHeight;if(scrollPos>=sectionTop&&scrollPos<sectionTop+sectionHeight){currentSection=section.getAttribute('id')}});this.navLinks.forEach(link=>{Utils.removeClass(link,'active');if(link.getAttribute('href')===`#${currentSection}`){Utils.addClass(link,'active')}})},setupSmoothScroll(){this.navLinks.forEach(link=>{link.addEventListener('click',(e)=>{e.preventDefault();const targetId=link.getAttribute('href');const targetSection=Utils.select(targetId);if(targetSection){window.scrollTo({top:targetSection.offsetTop-80,behavior:'smooth'});if(Utils.isMobile()&&this.sidebar){Utils.removeClass(this.sidebar,'open')}}})})},setupMobileMenu(){this.mobileMenuBtn.addEventListener('click',()=>{Utils.toggleClass(this.sidebar,'open')});document.addEventListener('click',(e)=>{if(Utils.isMobile()&&!this.sidebar.contains(e.target)&&!this.mobileMenuBtn.contains(e.target)){Utils.removeClass(this.sidebar,'open')}});document.addEventListener('keydown',(e)=>{if(e.key==='Escape'&&Utils.hasClass(this.sidebar,'open')){Utils.removeClass(this.sidebar,'open')}})}};const Modal={activeModal:null,init(){this.setupModalTriggers()},setupModalTriggers(){Utils.selectAll('[data-modal-target]').forEach(trigger=>{trigger.addEventListener('click',(e)=>{e.preventDefault();const targetId=trigger.getAttribute('data-modal-target');this.open(targetId)})});const openModalBtn=Utils.select('#openModal');const modalOverlay=Utils.select('#modalOverlay');if(openModalBtn&&modalOverlay){openModalBtn.addEventListener('click',()=>{this.openElement(modalOverlay)})}},open(modalId){const modal=Utils.select(modalId);if(modal){this.openElement(modal)}},openElement(modalElement){Utils.removeClass(modalElement,'hidden');document.body.style.overflow='hidden';this.activeModal=modalElement;this.setupCloseHandlers(modalElement);const event=new CustomEvent('beaba:modalOpen',{detail:{modal:modalElement}});document.dispatchEvent(event)},setupCloseHandlers(modalElement){const closeBtn=Utils.select('.modal-close, [data-modal-close]',modalElement);if(closeBtn){closeBtn.addEventListener('click',()=>this.close(modalElement))}
const cancelBtn=Utils.select('#cancelModal, [data-modal-cancel]',modalElement);if(cancelBtn){cancelBtn.addEventListener('click',()=>this.close(modalElement))}
modalElement.addEventListener('click',(e)=>{if(e.target===modalElement){this.close(modalElement)}});const escHandler=(e)=>{if(e.key==='Escape'&&this.activeModal===modalElement){this.close(modalElement)}};document.addEventListener('keydown',escHandler);modalElement._escHandler=escHandler},close(modalElement){Utils.addClass(modalElement,'hidden');document.body.style.overflow='auto';if(modalElement._escHandler){document.removeEventListener('keydown',modalElement._escHandler)}
if(this.activeModal===modalElement){this.activeModal=null}
const event=new CustomEvent('beaba:modalClose',{detail:{modal:modalElement}});document.dispatchEvent(event)}};const Toast={container:null,init(){this.createContainer();this.setupTriggers()},createContainer(){let container=Utils.select('#toastContainer');if(!container){container=document.createElement('div');container.id='toastContainer';container.className='toast-container';document.body.appendChild(container)}
this.container=container},setupTriggers(){const triggers={'#showSuccessToast':()=>this.show('success','Sucesso!','Suas alterações foram salvas com sucesso.'),'#showErrorToast':()=>this.show('error','Erro!','Não foi possível processar sua solicitação.'),'#showWarningToast':()=>this.show('warning','Atenção!','Você tem ações pendentes que precisam ser concluídas.'),'#showInfoToast':()=>this.show('info','Informação','Novo conteúdo disponível no módulo 3.')};Object.entries(triggers).forEach(([selector,handler])=>{const btn=Utils.select(selector);if(btn){btn.addEventListener('click',handler)}})},show(type,title,message,duration=BeabaDS.config.toastDuration){const icons={success:{emoji:'✓',color:'success'},error:{emoji:'⚠',color:'error'},warning:{emoji:'!',color:'warning'},info:{emoji:'ℹ',color:'info'}};const icon=icons[type]||icons.info;const toast=document.createElement('div');toast.className='toast animate-slide-up';toast.innerHTML=`
                <div class="toast-icon ${icon.color}">${icon.emoji}</div>
                <div class="toast-content">
                    <h4 class="toast-title">${title}</h4>
                    <p class="toast-message">${message}</p>
                </div>
                <button class="toast-close" aria-label="Fechar notificação">✕</button>
            `;this.container.appendChild(toast);const closeBtn=Utils.select('.toast-close',toast);closeBtn.addEventListener('click',()=>this.dismiss(toast));setTimeout(()=>{if(toast.parentElement){this.dismiss(toast)}},duration);const event=new CustomEvent('beaba:toastShow',{detail:{type,title,message,element:toast}});document.dispatchEvent(event);return toast},dismiss(toast){toast.style.animation='fadeOut 0.3s ease-out';setTimeout(()=>{if(toast.parentElement){toast.remove()}},BeabaDS.config.animationDuration)}};const Dropdown={init(){this.setupDropdowns()},setupDropdowns(){Utils.selectAll('.dropdown').forEach(dropdown=>{this.initDropdown(dropdown)})},initDropdown(dropdown){const toggle=Utils.select('.dropdown-toggle',dropdown);if(!toggle)return;toggle.addEventListener('click',(e)=>{e.stopPropagation();this.toggle(dropdown)});Utils.selectAll('.dropdown-item',dropdown).forEach(item=>{item.addEventListener('click',()=>{this.close(dropdown)})});document.addEventListener('click',(e)=>{if(!dropdown.contains(e.target)){this.close(dropdown)}})},toggle(dropdown){Utils.selectAll('.dropdown.active').forEach(other=>{if(other!==dropdown){Utils.removeClass(other,'active')}});Utils.toggleClass(dropdown,'active')},close(dropdown){Utils.removeClass(dropdown,'active')}};const Accordion={init(){this.setupAccordions()},setupAccordions(){Utils.selectAll('.accordion').forEach(accordion=>{this.initAccordion(accordion)})},initAccordion(accordion){const header=Utils.select('.accordion-header',accordion);if(!header)return;header.addEventListener('click',()=>{this.toggle(accordion)})},toggle(accordion){const isActive=Utils.hasClass(accordion,'active');const group=accordion.parentElement;if(group){Utils.selectAll('.accordion.active',group).forEach(other=>{if(other!==accordion){Utils.removeClass(other,'active')}})}
if(isActive){Utils.removeClass(accordion,'active')}else{Utils.addClass(accordion,'active')}
const event=new CustomEvent('beaba:accordionToggle',{detail:{accordion,isOpen:!isActive}});document.dispatchEvent(event)}};const Tabs={init(){this.setupTabs()},setupTabs(){Utils.selectAll('.tabs').forEach(tabContainer=>{this.initTabContainer(tabContainer)})},initTabContainer(tabContainer){const buttons=Utils.selectAll('.tab',tabContainer);const contents=Utils.selectAll('.tab-content',tabContainer);buttons.forEach(button=>{button.addEventListener('click',()=>{const targetTab=button.getAttribute('data-tab');this.switchTab(buttons,contents,button,targetTab)})})},switchTab(buttons,contents,activeButton,targetId){buttons.forEach(btn=>Utils.removeClass(btn,'active'));contents.forEach(content=>Utils.removeClass(content,'active'));Utils.addClass(activeButton,'active');const targetContent=Utils.select(`#${targetId}`);if(targetContent){Utils.addClass(targetContent,'active')}
const event=new CustomEvent('beaba:tabSwitch',{detail:{tabId:targetId}});document.dispatchEvent(event)}};const Forms={init(){this.setupValidation();this.setupCustomInputs()},setupValidation(){Utils.selectAll('form[data-validate]').forEach(form=>{form.addEventListener('submit',(e)=>{if(!this.validateForm(form)){e.preventDefault()}})})},validateForm(form){let isValid=!0;const inputs=Utils.selectAll('input[required], textarea[required], select[required]',form);inputs.forEach(input=>{if(!input.value.trim()){this.showError(input,'Este campo é obrigatório');isValid=!1}else{this.clearError(input)}});return isValid},showError(input,message){Utils.addClass(input,'error');const formGroup=input.closest('.form-group');if(formGroup){let feedback=Utils.select('.form-feedback',formGroup);if(!feedback){feedback=document.createElement('p');feedback.className='form-feedback error';formGroup.appendChild(feedback)}
feedback.textContent=message}},clearError(input){Utils.removeClass(input,'error');const formGroup=input.closest('.form-group');if(formGroup){const feedback=Utils.select('.form-feedback',formGroup);if(feedback){feedback.remove()}}},setupCustomInputs(){}};const Accessibility={init(){this.setupKeyboardNavigation();this.setupFocusManagement()},setupKeyboardNavigation(){document.addEventListener('keydown',(e)=>{if(e.key==='Tab'){document.body.classList.add('user-is-tabbing')}});document.addEventListener('mousedown',()=>{document.body.classList.remove('user-is-tabbing')})},setupFocusManagement(){document.addEventListener('beaba:modalOpen',(e)=>{const modal=e.detail.modal;const focusableElements=Utils.selectAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])',modal);if(focusableElements.length>0){focusableElements[0].focus()}})}};BeabaDS.init=function(){console.log(`🎨 Beabá do DinDin Design System v${this.version} inicializando...`);ThemeManager.init();Navigation.init();Modal.init();Toast.init();Dropdown.init();Accordion.init();Tabs.init();Forms.init();Accessibility.init();console.log('✅ Design System carregado com sucesso!');const event=new CustomEvent('beaba:dsReady',{detail:{version:this.version}});document.dispatchEvent(event)};BeabaDS.theme=ThemeManager;BeabaDS.modal=Modal;BeabaDS.toast=Toast;BeabaDS.dropdown=Dropdown;BeabaDS.accordion=Accordion;BeabaDS.tabs=Tabs;BeabaDS.forms=Forms;BeabaDS.utils=Utils;window.BeabaDS=BeabaDS;if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',()=>BeabaDS.init())}else{BeabaDS.init()}})(window);const baseUrl=$("body").data("base");$(document).ready(function(){$('a[href^="#"]').on('click',function(e){e.preventDefault();const target=$(this.getAttribute('href'));if(target.length){$('html, body').animate({scrollTop:target.offset().top-80},500)}})});$(document).ready(function(){$('a[href^="#"]').on('click',function(e){e.preventDefault();const target=$(this.getAttribute('href'));if(target.length){$('html, body').stop().animate({scrollTop:target.offset().top-80},800)}});$('.financial-education-cta-button').on('click',function(){console.log('Navegando para módulos')});$('.financial-education-pillar-card').hover(function(){$(this).find('.financial-education-pillar-icon').addClass('animate-bounce')},function(){$(this).find('.financial-education-pillar-icon').removeClass('animate-bounce')});$('.financial-education-nav-link').on('click',function(e){e.preventDefault();$('.financial-education-nav-link').removeClass('active');$(this).addClass('active');console.log('Navegando para:',$(this).text())});$(window).on('scroll',function(){const scrollPos=$(window).scrollTop();$('.financial-education-pillar-card').each(function(){const elemTop=$(this).offset().top;const elemBottom=elemTop+$(this).height();const windowBottom=scrollPos+$(window).height();if(windowBottom>elemTop&&scrollPos<elemBottom){$(this).addClass('animate-fade-in')}})})});;let estado={saldo:0,posicao:0,semana:1,rendimentosPendentes:0,historico:[],portfolio:[],movendo:!1,owned_assets:{},investimentos:{total:0,alocacao:{rendaFixa:0,multimercado:0,rendaVariavel:0,cambial:0},valores:{rendaFixa:0,multimercado:0,rendaVariavel:0,cambial:0}}};let casas=[];const gridMap=[0,1,2,3,4,5,19,-1,-1,-1,-1,6,18,-1,-1,-1,-1,7,17,-1,-1,-1,-1,8,16,-1,-1,-1,-1,9,15,14,13,12,11,10];let dadosGrafico={labels:[],rendaFixa:[],multimercado:[],rendaVariavel:[],cambial:[]};let grafico=null;function getIconHtml(iconString){if(!iconString)return'❓';if(iconString.includes('fa-')||iconString.includes('fas ')||iconString.includes('fab ')||iconString.includes('far ')){return `<i class="${iconString}"></i>`}
return iconString}
$(document).ready(function(){initGame()});function initGame(){if(typeof SERVER_BOARD_CONFIG!=='undefined'&&SERVER_BOARD_CONFIG.length>0){casas=SERVER_BOARD_CONFIG.map(c=>({id:parseInt(c.position),tipo:c.type,nome:c.name,icone:c.icon,preco:parseFloat(c.purchase_price||0),rendimentoSemanal:parseFloat(c.weekly_yield_percent||0),categoria:c.category||'geral',dono:null}))}
if(typeof SERVER_INITIAL_STATE!=='undefined'&&SERVER_INITIAL_STATE!==null){console.log("Aplicando estado inicial do servidor...",SERVER_INITIAL_STATE);aplicarEstado(SERVER_INITIAL_STATE)}else{console.warn("Estado inicial não encontrado. Tentando AJAX...");syncState()}
criarTabuleiro();gerarDadosGrafico()}
function aplicarEstado(data){if(!data)return;estado.saldo=parseFloat(data.saldo||0);estado.posicao=parseInt(data.posicao||0);estado.semana=parseInt(data.semana||1);estado.rendimentosPendentes=parseFloat(data.rendimentosPendentes||0);estado.investimentos.total=parseFloat(data.investimentos.total||0);estado.owned_assets=data.owned_assets||{};estado.portfolio=data.portfolio||[];if(data.investimentos&&data.investimentos.alocacao){estado.investimentos.valores={rendaFixa:parseFloat(data.investimentos.alocacao.rendaFixa||0),multimercado:parseFloat(data.investimentos.alocacao.multimercado||0),rendaVariavel:parseFloat(data.investimentos.alocacao.rendaVariavel||0),cambial:parseFloat(data.investimentos.alocacao.cambial||0)}}
casas.forEach(c=>{if(estado.owned_assets[c.id]){c.dono='jogador'}else{c.dono=null}});atualizarInterface();atualizarDisplayRendimentos();atualizarCardAtivo()}
function syncState(){$.get(baseUrl+"/game/api/state",function(response){if(response.success){aplicarEstado(response);criarTabuleiro()}})}
function girarDados(){if(estado.movendo)return;if(estado.saldo<5){mostrarModal('😢','Saldo Insuficiente','Você precisa de D$ 5!','','<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');return}
estado.movendo=!0;$('#btn-girar').prop('disabled',!0);const $dado1=$('#dado1'),$dado2=$('#dado2');$dado1.addClass('invest-animando');$dado2.addClass('invest-animando');$.post(baseUrl+"/game/api/roll",{},function(response){if(!response.success){estado.movendo=!1;$dado1.removeClass('invest-animando');$dado2.removeClass('invest-animando');$('#btn-girar').prop('disabled',!1);console.error(response.error||"Erro ao jogar dados");return}
let count=0;const animacao=setInterval(()=>{$dado1.text(Math.floor(Math.random()*6)+1);$dado2.text(Math.floor(Math.random()*6)+1);count++;if(count>=15){clearInterval(animacao);$dado1.removeClass('invest-animando');$dado2.removeClass('invest-animando');$dado1.text(response.dice1);$dado2.text(response.dice2);$('#dados-total').text(response.total);estado.saldo=parseFloat(response.new_balance||0);atualizarInterface();moverPeao(response.new_position,()=>{estado.posicao=response.new_position;estado.movendo=!1;$('#btn-girar').prop('disabled',!1);processarResultadoJogada(response)})}},80)}).fail(function(){estado.movendo=!1;$dado1.removeClass('invest-animando');$dado2.removeClass('invest-animando');$('#btn-girar').prop('disabled',!1);console.error("Erro de conexão")})}
function moverPeao(destino,callback){let atual=estado.posicao;const totalCasas=casas.length;let passos=(destino>=atual)?(destino-atual):((totalCasas-atual)+destino);let contador=0;const mover=()=>{if(contador<passos){estado.posicao=(estado.posicao+1)%totalCasas;criarTabuleiro();atualizarCardAtivo();contador++;setTimeout(mover,250)}else{callback()}};if(passos>0)mover();else callback()}
function processarResultadoJogada(data){const tile=data.tile;const event=data.event;estado.saldo=parseFloat(data.new_balance||0);atualizarInterface();if(event){if(event.type==='luck'){mostrarModal('🍀','Boa Notícia!',event.text,`<div class="invest-modal-info" style="color: #27ae60; font-size: 24px; text-align: center;">+ D$ ${parseFloat(event.value).toFixed(2)}</div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Receber!</button>')}else{mostrarModal('😓','Imprevisto!',event.text,`<div class="invest-modal-info" style="color: #e74c3c; font-size: 24px; text-align: center;">- D$ ${Math.abs(parseFloat(event.value)).toFixed(2)}</div>`,'<button class="btn btn-secondary btn-md" onclick="fecharModal()">Pagar</button>')}
return}
const casa=casas[estado.posicao];if(!casa)return;const iconeHtml=getIconHtml(casa.icone);switch(casa.tipo){case 'inicio':mostrarModal(casa.icone,casa.nome,'Ponto de Partida','<div class="invest-modal-info">Você completou uma volta no tabuleiro!</div><div class="invest-modal-info">Deseja regenerar o tabuleiro com novos itens?</div>',`<button class="btn btn-primary btn-md" onclick="resetarTabuleiro()"><i class="fas fa-redo"></i> Sim, Resetar!</button>
                 <button class="btn btn-secondary btn-md" onclick="fecharModal()">Não, Continuar</button>`);break;case 'ativo':const rend=(casa.preco*casa.rendimentoSemanal/100).toFixed(2);if(estado.owned_assets[casa.id]){mostrarModal(casa.icone,casa.nome,'Seu Ativo',`<div class="invest-modal-info" style="color: #27ae60;">✅ Este ativo já é seu!</div>
                        <div class="invest-modal-info">Rendimento semanal: <strong>D$ ${rend}</strong> (${casa.rendimentoSemanal}%)</div>`,'<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>')}else{if(estado.saldo>=casa.preco){mostrarModal(casa.icone,casa.nome,'Oportunidade!',`<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>
                            <div class="invest-modal-info" style="color: #27ae60;"><strong>Rendimento:</strong> ${casa.rendimentoSemanal}% por semana (D$ ${rend})</div>
                            <div class="invest-modal-info">Deseja comprar este ativo?</div>`,`<button class="btn btn-primary btn-md" onclick="comprarAtivo(${casa.id})">Comprar</button>
                            <button class="btn btn-secondary btn-md" onclick="fecharModal()">Recusar</button>`)}else{mostrarModal(casa.icone,casa.nome,'Saldo Insuficiente',`<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>
                            <div class="invest-modal-info" style="color: #e74c3c;">Faltam D$ ${(casa.preco - estado.saldo).toFixed(2)}</div>`,'<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>')}}
break;case 'banco':abrirInvestimentos();break;case 'neutro':mostrarModal(casa.icone,casa.nome,'Zona Neutra','<div class="invest-modal-info">Apenas relaxe.</div>','<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');break}}
function comprarAtivo(id){$.post(baseUrl+"/game/api/buy",{},function(response){if(response.success){fecharModal();syncState();const casa=casas.find(c=>c.id===id);setTimeout(()=>{mostrarModal('🎉','Parabéns!','Ativo adquirido!',`<div class="invest-modal-info" style="text-align: center;">${getIconHtml(casa.icone)} ${casa.nome} agora é seu!</div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>')},300)}else{console.error(response.error)}})}
function avancarSemana(){$.post(baseUrl+"/game/api/turn",{},function(response){if(response.success){estado.semana=parseInt(response.week||1);estado.rendimentosPendentes=parseFloat(response.total_pending||0);let resumo=parseFloat(response.new_income||0)>0?`<div class="invest-modal-info" style="text-align: center; color: #27ae60; font-size: 20px;">+ D$ ${parseFloat(response.new_income || 0).toFixed(2)} gerados!</div>`:'<div class="invest-modal-info">Nova semana iniciada!</div>';mostrarModal('📅','Semana '+estado.semana,'Relatório Semanal',resumo,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Continuar</button>');atualizarInterface();atualizarDisplayRendimentos()}else{console.error(response.error)}})}
function coletarRendimentos(){console.log('🎯 Coletando rendimentos... baseUrl =',baseUrl);if(estado.rendimentosPendentes<=0){alert('Nada a coletar! Você precisa gerar rendimentos primeiro.');return}
$.post(baseUrl+"/game/api/collect",{},function(response){console.log('📨 Resposta do servidor:',response);if(response.success){const valor=parseFloat(response.collected||0);estado.saldo=parseFloat(response.new_balance||0);estado.rendimentosPendentes=0;atualizarInterface();atualizarDisplayRendimentos();mostrarModal('🎉','Coletado!','Dinheiro na conta!',`<div class="invest-modal-info" style="color: #27ae60; font-size: 24px; text-align: center;">+ D$ ${valor.toFixed(2)}</div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>')}else{console.error('❌ Erro:',response.error);alert('Erro ao coletar: '+(response.error||'Erro desconhecido'))}}).fail(function(xhr,status,error){console.error('❌ Erro AJAX:',error,xhr);alert('Erro na requisição: '+error)})}
function atualizarDisplayRendimentos(){$('#rendimentos-pendentes').text('D$ '+estado.rendimentosPendentes.toFixed(2));if(estado.rendimentosPendentes>0){$('#card-rendimentos').css('animation','invest-pulse-green 2s infinite')}else{$('#card-rendimentos').css('animation','none')}}
function atualizarInterface(){$('#saldo-display').text('D$ '+estado.saldo.toFixed(2));$('#saldo-header').text('D$ '+estado.saldo.toFixed(0));$('#investido-header').text('D$ '+estado.investimentos.total.toFixed(0));$('#casa-display').text((parseInt(estado.posicao)+1));$('#semana-atual').text(estado.semana);$('#semana-atual-sidebar').text(estado.semana);const ativosCount=Object.keys(estado.owned_assets).length;$('#ativos-count').text(ativosCount);$('#progress-ativos').css('width',Math.min((ativosCount/12)*100,100)+'%')}
function criarTabuleiro(){const tabuleiro=$('#tabuleiro');tabuleiro.empty();for(let i=0;i<36;i++){const casaIndex=gridMap[i];if(casaIndex===-1||casaIndex===undefined||casaIndex>=casas.length){tabuleiro.append('<div class="invest-casa-vazia"></div>')}else{const casa=casas[casaIndex];const isAtual=parseInt(casaIndex)===parseInt(estado.posicao);const isDono=estado.owned_assets[casa.id];let classes=`invest-casa invest-tipo-${casa.tipo}`;if(isAtual)classes+=' invest-ativa';if(isDono)classes+=' invest-comprada';let rendInfo='';if(casa.rendimentoSemanal>0){const rendValor=(casa.preco*casa.rendimentoSemanal/100).toFixed(2);rendInfo=`<div class="invest-casa-rendimento">${casa.rendimentoSemanal}%</div>`}
const casaHTML=`
                <div class="${classes}" data-id="${casa.id}" onclick="cliqueCasa(${casa.id})">
                    ${rendInfo}
                    <div class="invest-casa-icone">${getIconHtml(casa.icone)}</div>
                    <div class="invest-casa-nome">${casa.nome}</div>
                    ${casa.preco > 0 ? `<div class="invest-casa-preco">D$ ${casa.preco}</div>` : ''}
                    ${isAtual ? '<div class="invest-peao-marker"><i class="fas fa-user"></i></div>' : ''}
                </div>
            `;tabuleiro.append(casaHTML)}}}
function atualizarCardAtivo(){if(!casas[estado.posicao])return;const casa=casas[estado.posicao];$('#card-icone').html(getIconHtml(casa.icone));$('#card-nome').text(casa.nome);const tipos={'inicio':'Ponto de Partida','ativo':'Ativo para Investir','sorte':'Evento de Sorte','reves':'Imprevisto','banco':'Banco','neutro':'Zona Segura'};$('#card-tipo').text(tipos[casa.tipo]||'');$('#card-preco').text(casa.preco>0?'D$ '+casa.preco:'');if(casa.rendimentoSemanal>0){const rend=(casa.preco*casa.rendimentoSemanal/100).toFixed(2);$('#card-rendimento').html(`<i class="fas fa-chart-line"></i> Rende ${casa.rendimentoSemanal}%/semana (D$ ${rend})`)}else{$('#card-rendimento').text('')}}
function cliqueCasa(id){const casa=casas.find(c=>c.id===id);if(!casa)return;let info=`<div class="invest-modal-info"><strong>Tipo:</strong> ${casa.tipo}</div>`;if(casa.preco>0)info+=`<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>`;if(casa.rendimentoSemanal>0){const rend=(casa.preco*casa.rendimentoSemanal/100).toFixed(2);info+=`<div class="invest-modal-info" style="color: #27ae60;"><strong>Rendimento:</strong> ${casa.rendimentoSemanal}%/semana (D$ ${rend})</div>`}
if(estado.owned_assets[casa.id])info+='<div class="invest-modal-info" style="color: #27ae60;">✅ Você é o dono!</div>';mostrarModal(casa.icone,casa.nome,'Informações',info,'<button class="btn btn-secondary btn-md" onclick="fecharModal()">Fechar</button>')}
function mostrarModal(icone,titulo,subtitulo,conteudo,acoes){$('#modal-icone').html(getIconHtml(icone));$('#modal-titulo').text(titulo);$('#modal-subtitulo').text(subtitulo);$('#modal-conteudo').html(conteudo);$('#modal-acoes').html(acoes);$('#modal-overlay, #modal').fadeIn(200)}
function fecharModal(){$('#modal-overlay, #modal').fadeOut(200)}
function fecharInvestimentos(){$('#modal-invest-overlay, #modal-investimentos').fadeOut(200)}
function abrirResgate(){console.log('💸 Abrindo modal de resgate...');$('#resgate-total-investido').text('D$ '+parseFloat(estado.investimentos.total).toFixed(2));$('#resgate-saldo-livre').text('D$ '+parseFloat(estado.saldo).toFixed(2));$('#resgate-rf').text('D$ '+parseFloat(estado.investimentos.valores.rendaFixa||0).toFixed(2));$('#resgate-mm').text('D$ '+parseFloat(estado.investimentos.valores.multimercado||0).toFixed(2));$('#resgate-rv').text('D$ '+parseFloat(estado.investimentos.valores.rendaVariavel||0).toFixed(2));$('#resgate-cambial').text('D$ '+parseFloat(estado.investimentos.valores.cambial||0).toFixed(2));$('#valor-resgate').val('');$('#modal-resgate-overlay, #modal-resgate').fadeIn(200)}
function fecharResgate(){$('#modal-resgate-overlay, #modal-resgate').fadeOut(200)}
function processarResgate(){const valor=parseFloat($('#valor-resgate').val());console.log('💸 Resgatando D$',valor);if(!valor||valor<=0){alert('Digite um valor válido!');return}
if(valor>estado.investimentos.total){alert('Você não tem D$ '+valor.toFixed(2)+' investidos!');return}
$.post(baseUrl+"/game/api/withdraw",{amount:valor},function(response){console.log('📨 Resposta do resgate:',response);if(response.success){estado.saldo=parseFloat(response.balance||0);estado.investimentos.total=parseFloat(response.invested||0);syncState();fecharResgate();mostrarModal('✅','Resgate Realizado!','Dinheiro em sua conta!',`<div class="invest-modal-info" style="color: #27ae60; font-size: 20px; text-align: center;">+ D$ ${valor.toFixed(2)}</div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>');atualizarInterface()}else{console.error('❌ Erro:',response.error);alert('Erro ao resgatar: '+(response.error||'Erro desconhecido'))}}).fail(function(xhr,status,error){console.error('❌ Erro AJAX:',error);alert('Erro na requisição: '+error)})}
function abrirInvestimentos(){$('#modal-invest-overlay, #modal-investimentos').fadeIn(200);atualizarInterfaceInvestimentos();const totalInvestido=estado.investimentos.total||0;$('#valor-investir').val(totalInvestido>0?totalInvestido:'');if(totalInvestido>0){const rf=estado.investimentos.valores.rendaFixa||0;const mm=estado.investimentos.valores.multimercado||0;const rv=estado.investimentos.valores.rendaVariavel||0;const cb=estado.investimentos.valores.cambial||0;const pctRF=totalInvestido>0?Math.round((rf/totalInvestido)*100):0;const pctMM=totalInvestido>0?Math.round((mm/totalInvestido)*100):0;const pctRV=totalInvestido>0?Math.round((rv/totalInvestido)*100):0;const pctCB=totalInvestido>0?Math.round((cb/totalInvestido)*100):0;$('#slider-renda-fixa').val(pctRF);$('#slider-multimercado').val(pctMM);$('#slider-renda-variavel').val(pctRV);$('#slider-cambial').val(pctCB)}else{$('#slider-renda-fixa').val(0);$('#slider-multimercado').val(0);$('#slider-renda-variavel').val(0);$('#slider-cambial').val(0)}
calcularDistribuicao()}
function abrirCarteira(){const ativos=estado.portfolio;let totalRend=0;let lista='';if(ativos&&ativos.length>0){ativos.forEach(a=>{const rend=parseFloat(a.rendimento||0);const yieldPct=parseFloat(a.yield_pct||0);const preco=parseFloat(a.price||0);totalRend+=rend;lista+=`
                <div class="invest-ativo-card">
                    <div class="invest-ativo-card-icone">${getIconHtml(a.icon)}</div>
                    <div class="invest-ativo-card-info">
                        <div class="invest-ativo-card-nome">${a.name}</div>
                        <div class="invest-ativo-card-valor">Valor: D$ ${preco.toFixed(2)}</div>
                    </div>
                    <div class="invest-ativo-card-rendimento">
                        <div class="invest-ativo-card-taxa">+${yieldPct.toFixed(2)}%</div>
                        <div class="invest-ativo-card-ganho">D$ ${rend.toFixed(2)}/sem</div>
                    </div>
                    <button class="invest-ativo-card-venda" onclick="venderAtivo(${a.id}, '${a.name.replace(/'/g, "\\'")}', ${preco})" title="Vender este ativo">
                        <i class="fas fa-tag"></i> Vender
                    </button>
                </div>
            `})}else{lista='<div class="invest-modal-info" style="text-align: center;">Você ainda não possui ativos.</div>'}
$('#ativos-subtitulo').text((ativos?ativos.length:0)+' ativo(s) adquiridos');$('#ativos-lista').html(lista);$('#total-rend-semana').text('D$ '+totalRend.toFixed(2));$('#modal-ativos-overlay, #modal-ativos').fadeIn(200)}
function fecharAtivos(){$('#modal-ativos-overlay, #modal-ativos').fadeOut(200)}
function resetarTabuleiro(){console.log('🔄 Regenerando tabuleiro com novos itens...');$.post(baseUrl+"/game/api/reset-board",{},function(response){console.log('📨 Resposta do reset:',response);if(response.success&&response.new_board){casas=response.new_board.map(c=>({id:parseInt(c.position),tipo:c.type,nome:c.name,icone:c.icon,preco:parseFloat(c.purchase_price||0),rendimentoSemanal:parseFloat(c.weekly_yield_percent||0),categoria:c.category||'geral',dono:null}));fecharModal();criarTabuleiro();atualizarCardAtivo();mostrarModal('🎉','Tabuleiro Regenerado!','Novos itens disponíveis!','<div class="invest-modal-info" style="color: #27ae60;">✨ Procure novas oportunidades no tabuleiro!</div>','<button class="btn btn-primary btn-md" onclick="fecharModal()">Vamos lá!</button>')}else{console.error('❌ Erro ao resetar:',response.error);alert('Erro ao regenerar tabuleiro: '+(response.error||'Erro desconhecido'))}}).fail(function(xhr,status,error){console.error('❌ Erro AJAX:',error);alert('Erro na requisição: '+error)})}
function venderAtivo(id,nome,preco){console.log('🏷️ Vendendo ativo:',nome,'ID:',id,'Preço:',preco);if(!confirm(`Tem certeza que deseja vender ${nome} por D$ ${preco.toFixed(2)}?`)){return}
$.post(baseUrl+"/game/api/sell",{asset_id:id},function(response){console.log('📨 Resposta da venda:',response);if(response.success){estado.saldo=parseFloat(response.new_balance||0);estado.portfolio=response.portfolio||[];atualizarInterface();abrirCarteira();mostrarModal('✅','Ativo Vendido!',`${nome} foi vendido com sucesso!`,`<div class="invest-modal-info" style="color: #27ae60; font-size: 20px; text-align: center;">+ D$ ${preco.toFixed(2)}</div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>')}else{console.error('❌ Erro na venda:',response.error);alert('Erro ao vender: '+(response.error||'Erro desconhecido'))}}).fail(function(xhr,status,error){console.error('❌ Erro AJAX:',error);alert('Erro na requisição: '+error)})}
function abrirHistorico(){$.get(baseUrl+"/game/api/history",function(response){let lista='';if(response.success&&response.history.length>0){response.history.forEach(h=>{lista+=`<div style="padding: 6px; background: #f8f9fa; border-radius: 6px; margin-bottom: 4px; font-size: 12px;">
                    <strong>${h.acao}</strong> <span style="float:right; color:#888">${h.week}ª Sem</span>
                </div>`})}else{lista='<div class="invest-modal-info">Nenhuma jogada ainda.</div>'}
mostrarModal('📋','Histórico','Últimas jogadas',`<div style="max-height: 250px; overflow-y: auto;">${lista}</div>`,'<button class="btn btn-secondary btn-md" onclick="fecharModal()">Fechar</button>')})}
function investir(){const valor=parseInt($('#valor-investir').val())||0;if(valor<=0){alert('Digite um valor válido!');return}
const rf=parseInt($('#slider-renda-fixa').val())||0;const mm=parseInt($('#slider-multimercado').val())||0;const rv=parseInt($('#slider-renda-variavel').val())||0;const cb=parseInt($('#slider-cambial').val())||0;const totalAlocacao=rf+mm+rv+cb;if(totalAlocacao!==100){alert('⚠️ A alocação deve somar exatamente 100%!\nAtualmente: '+totalAlocacao+'%');return}
if(valor>estado.saldo){alert('❌ Saldo insuficiente! Você tem D$ '+estado.saldo.toFixed(2));return}
const alloc={rendaFixa:rf,multimercado:mm,rendaVariavel:rv,cambial:cb};$.post(baseUrl+"/game/api/invest",{amount:valor,allocation:alloc},function(response){if(response.success){if(response.balance!==undefined){estado.saldo=parseFloat(response.balance)}
if(response.invested!==undefined){estado.investimentos.total=parseFloat(response.invested)}
if(response.allocation){estado.investimentos.valores={rendaFixa:parseFloat(response.allocation.rendaFixa||0),multimercado:parseFloat(response.allocation.multimercado||0),rendaVariavel:parseFloat(response.allocation.rendaVariavel||0),cambial:parseFloat(response.allocation.cambial||0)}}
$('#valor-investir').val('');console.log('✅ Investimento realizado com sucesso!');atualizarInterfaceInvestimentos();fecharInvestimentos();mostrarModal('✅','Investimento Realizado!','Seus fundos foram alocados',`<div style="text-align: center; font-size: 16px;">
                    <div style="margin: 10px 0;">D$ ${valor.toFixed(2)} investidos</div>
                    <div style="font-size: 12px; color: #666; margin-top: 10px;">
                        RF: ${rf}% | MM: ${mm}% | RV: ${rv}% | Câmbio: ${cb}%
                    </div>
                </div>`,'<button class="btn btn-primary btn-md" onclick="fecharModal();">Ótimo!</button>');setTimeout(syncState,300)}else{console.error('❌ Erro:',response.error);alert('Erro ao investir: '+(response.error||'Tente novamente'))}})}
function resgatar(){const valor=parseInt($('#valor-investir').val())||0;if(valor<=0){console.error('Digite um valor válido!');return}
$.post(baseUrl+"/game/api/withdraw",{amount:valor},function(response){if(response.success){$('#valor-investir').val('');console.error('Resgate realizado com sucesso!');syncState();setTimeout(atualizarInterfaceInvestimentos,500)}else{console.error(response.error)}})}
function atualizarInterfaceInvestimentos(){const patrimonio=estado.saldo+estado.investimentos.total;const totalInvestido=estado.investimentos.total||0;const $investTotal=$('#invest-total');$investTotal.text('D$ '+estado.investimentos.total.toFixed(2));$investTotal.addClass('invest-valor-atualizado');setTimeout(()=>{$investTotal.removeClass('invest-valor-atualizado')},1000);$('#invest-saldo-livre').text('D$ '+estado.saldo.toFixed(2));$('#invest-patrimonio').text('D$ '+patrimonio.toFixed(2));const rf=estado.investimentos.valores.rendaFixa||0;const mm=estado.investimentos.valores.multimercado||0;const rv=estado.investimentos.valores.rendaVariavel||0;const cb=estado.investimentos.valores.cambial||0;$('#valor-renda-fixa').text('D$ '+rf.toFixed(2));$('#valor-multimercado').text('D$ '+mm.toFixed(2));$('#valor-renda-variavel').text('D$ '+rv.toFixed(2));$('#valor-cambial').text('D$ '+cb.toFixed(2));const pctRF=totalInvestido>0?(rf/totalInvestido)*100:0;const pctMM=totalInvestido>0?(mm/totalInvestido)*100:0;const pctRV=totalInvestido>0?(rv/totalInvestido)*100:0;const pctCB=totalInvestido>0?(cb/totalInvestido)*100:0;$('#barra-renda-fixa').css('width',pctRF+'%');$('#barra-multimercado').css('width',pctMM+'%');$('#barra-renda-variavel').css('width',pctRV+'%');$('#barra-cambial').css('width',pctCB+'%');$('#pct-investido-renda-fixa').text(Math.round(pctRF)+'%');$('#pct-investido-multimercado').text(Math.round(pctMM)+'%');$('#pct-investido-renda-variavel').text(Math.round(pctRV)+'%');$('#pct-investido-cambial').text(Math.round(pctCB)+'%')}
function validarInputInvestimento(){const inputElement=$('#valor-investir');const valor=parseFloat(inputElement.val())||0;const saldo=estado.saldo||0;const erroElement=$('#erro-investimento');if(valor<0){inputElement.val('0');erroElement.text('❌ Valores negativos não são permitidos');erroElement.show();inputElement.addClass('invest-investir-input-erro');return}
if(valor>saldo){erroElement.html(`⚠️ Saldo insuficiente! Você possui D$ ${saldo.toFixed(2)}`);erroElement.show();inputElement.addClass('invest-investir-input-erro')}else{erroElement.hide();inputElement.removeClass('invest-investir-input-erro')}
calcularDistribuicao()}
function calcularDistribuicao(){const valorInvestir=parseFloat($('#valor-investir').val())||0;const rf=parseInt($('#slider-renda-fixa').val())||0;const mm=parseInt($('#slider-multimercado').val())||0;const rv=parseInt($('#slider-renda-variavel').val())||0;const cb=parseInt($('#slider-cambial').val())||0;const total=rf+mm+rv+cb;const valorRF=(valorInvestir*rf)/100;const valorMM=(valorInvestir*mm)/100;const valorRV=(valorInvestir*rv)/100;const valorCB=(valorInvestir*cb)/100;$('#pct-renda-fixa').text(rf+'%');$('#pct-multimercado').text(mm+'%');$('#pct-renda-variavel').text(rv+'%');$('#pct-cambial').text(cb+'%');$('#investindo-renda-fixa').text('D$ '+valorRF.toFixed(2));$('#investindo-multimercado').text('D$ '+valorMM.toFixed(2));$('#investindo-renda-variavel').text('D$ '+valorRV.toFixed(2));$('#investindo-cambial').text('D$ '+valorCB.toFixed(2));$('#pct-novo-renda-fixa').text(rf+'%');$('#pct-novo-multimercado').text(mm+'%');$('#pct-novo-renda-variavel').text(rv+'%');$('#pct-novo-cambial').text(cb+'%');$('#total-investir-novo').text('D$ '+(valorInvestir>0?valorInvestir.toFixed(2):'0.00'));const saldoDisponivel=Math.max(0,estado.saldo-valorInvestir);$('#saldo-disponivel-investir').text('D$ '+estado.saldo.toFixed(2));const $totalAlocado=$('#total-alocado');$totalAlocado.text(total+'%');if(total===100)$totalAlocado.removeClass('invest-excedido').addClass('invest-ok');else if(total>100)$totalAlocado.removeClass('invest-ok').addClass('invest-excedido');else $totalAlocado.removeClass('invest-ok invest-excedido')}
function atualizarAlocacao(){const rf=parseInt($('#slider-renda-fixa').val());const mm=parseInt($('#slider-multimercado').val());const rv=parseInt($('#slider-renda-variavel').val());const cb=parseInt($('#slider-cambial').val());$('#pct-renda-fixa').text(rf+'%');$('#pct-multimercado').text(mm+'%');$('#pct-renda-variavel').text(rv+'%');$('#pct-cambial').text(cb+'%');const total=rf+mm+rv+cb;const $totalAlocado=$('#total-alocado');$totalAlocado.text(total+'%');if(total===100)$totalAlocado.removeClass('invest-excedido').addClass('invest-ok');else if(total>100)$totalAlocado.removeClass('invest-ok').addClass('invest-excedido');else $totalAlocado.removeClass('invest-ok invest-excedido')}
function gerarDadosGrafico(){const hoje=new Date();for(let i=29;i>=0;i--){const data=new Date(hoje);data.setDate(data.getDate()-i);dadosGrafico.labels.push(data.toLocaleDateString('pt-BR',{day:'2-digit',month:'2-digit'}))}
criarGrafico()}
function criarGrafico(){const canvas=document.getElementById('graficoInvestimentos');if(!canvas)return;const ctx=canvas.getContext('2d');if(grafico)grafico.destroy();grafico=new Chart(ctx,{type:'line',data:{labels:['Sem 1','Sem 2','Sem 3','Sem 4'],datasets:[{label:'Performance',data:[100,101,102,104],borderColor:'#3498db'}]},options:{responsive:!0,maintainAspectRatio:!1}})};document.addEventListener('DOMContentLoaded',function(){const themeToggle=document.getElementById('themeToggle');const themeIcon=themeToggle?.querySelector('i');const htmlElement=document.documentElement;const savedTheme=localStorage.getItem('dashboard-theme')||'light';function updateThemeIcon(theme){if(themeIcon){if(theme==='dark'){themeIcon.classList.remove('fa-moon');themeIcon.classList.add('fa-sun')}else{themeIcon.classList.remove('fa-sun');themeIcon.classList.add('fa-moon')}}}
if(savedTheme==='dark'){htmlElement.setAttribute('data-theme','dark');updateThemeIcon('dark')}else{htmlElement.setAttribute('data-theme','light');updateThemeIcon('light')}
if(themeToggle){themeToggle.addEventListener('click',function(e){e.preventDefault();const currentTheme=htmlElement.getAttribute('data-theme');const newTheme=currentTheme==='dark'?'light':'dark';htmlElement.setAttribute('data-theme',newTheme);localStorage.setItem('dashboard-theme',newTheme);updateThemeIcon(newTheme)})}});(function(){'use strict';class HowItWorksAccordion{constructor(){this.init()}
init(){this.setupEventListeners()}
setupEventListeners(){const buttons=document.querySelectorAll('.howItWorks-accordion-btn');buttons.forEach(button=>{button.addEventListener('click',(e)=>{this.handleAccordionClick(button)})})}
handleAccordionClick(button){const contentId=button.getAttribute('data-accordion-id');const content=document.getElementById(contentId);const group=button.closest('.howItWorks-accordion');const isOpen=button.getAttribute('aria-expanded')==='true';if(group){const otherButtons=group.querySelectorAll('.howItWorks-accordion-btn');otherButtons.forEach(otherBtn=>{if(otherBtn!==button){this.closeAccordion(otherBtn)}})}
if(isOpen){this.closeAccordion(button)}else{this.openAccordion(button)}}
openAccordion(button){const contentId=button.getAttribute('data-accordion-id');const content=document.getElementById(contentId);if(!content)return;button.setAttribute('aria-expanded','true');content.classList.add('open');content.style.maxHeight=content.scrollHeight+'px'}
closeAccordion(button){const contentId=button.getAttribute('data-accordion-id');const content=document.getElementById(contentId);if(!content)return;button.setAttribute('aria-expanded','false');content.classList.remove('open');content.style.maxHeight='0px'}}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',()=>{new HowItWorksAccordion()})}else{new HowItWorksAccordion()}})();(function($){'use strict';const CONFIG={completionThreshold:95,debugEnabled:!0,ajaxEndpoint:null,ajaxTimeout:10000,debugPrefix:'[AULA]',autoSaveInterval:30000,retryAttempts:3,retryDelay:2000};const state={player:null,completionRecorded:!1,videoDuration:0,currentTime:0,progressPercentage:0,videoId:null,lastDebugPercentage:0,lastSavedProgress:0,retryCount:0,lessonSlug:null,lessonId:null,moduleId:null};function debug(message,data=null,level='log'){if(!CONFIG.debugEnabled)return;const timestamp=new Date().toLocaleTimeString('pt-BR');const prefix=`${CONFIG.debugPrefix} [${timestamp}]`;const styles={log:'color: #2DD4BF; font-weight: bold;',success:'color: #38A169; font-weight: bold;',warning:'color: #F59E0B; font-weight: bold;',error:'color: #EF4444; font-weight: bold;',info:'color: #3B82F6; font-weight: bold;'};const consoleMethods={log:console.log,success:console.log,warning:console.warn,error:console.error,info:console.info};const style=styles[level]||styles.log;const consoleMethod=consoleMethods[level]||console.log;if(data!==null&&typeof data==='object'){consoleMethod.call(console,`%c${prefix} ${message}`,style,data)}else{consoleMethod.call(console,`%c${prefix} ${message}`,style)}}
function formatTime(seconds){if(!seconds||isNaN(seconds))return'00:00:00';const hours=Math.floor(seconds/3600);const minutes=Math.floor((seconds%3600)/60);const secs=Math.floor(seconds%60);return[hours,minutes,secs].map(x=>x.toString().padStart(2,'0')).join(':')}
function sanitizeData(data){if(typeof data==='string'){return data.trim()}
return data}
function elementExists(selector){return $(selector).length>0}
function initConfig(){const $body=$('body');const baseUrl=$body.data('base')||'';CONFIG.ajaxEndpoint=baseUrl+'/aula/progresso';debug('⚙️ Configuração inicializada',{endpoint:CONFIG.ajaxEndpoint,threshold:CONFIG.completionThreshold+'%'},'info')}
function loadLessonData(){debug('📥 Carregando dados da aula...',null,'info');const $lessonSlug=$('input[name="lesson_slug"]');const $lessonId=$('input[name="lesson_id"]');const $moduleId=$('input[name="module_id"]');state.lessonSlug=sanitizeData($lessonSlug.val());state.lessonId=sanitizeData($lessonId.val());state.moduleId=sanitizeData($moduleId.val());const hasAllData=state.lessonSlug&&state.lessonId&&state.moduleId;debug(hasAllData?'✅ Dados carregados':'❌ Dados incompletos',{lessonSlug:state.lessonSlug||'MISSING',lessonId:state.lessonId||'MISSING',moduleId:state.moduleId||'MISSING'},hasAllData?'success':'error');return hasAllData}
function initVideoTracking(){debug('🎬 Inicializando tracking de vídeo',null,'info');const $iframe=$('iframe[src*="player.vimeo.com"]');if($iframe.length===0){debug('❌ Iframe do Vimeo não encontrado',null,'error');return!1}
debug('✅ Iframe encontrado',{count:$iframe.length,src:$iframe.attr('src')},'success');const src=$iframe.attr('src');const videoIdMatch=src.match(/\/video\/(\d+)/);state.videoId=videoIdMatch?videoIdMatch[1]:null;if(!state.videoId){debug('❌ ID do vídeo não identificado',{src},'error');return!1}
debug('📹 Video ID identificado',{videoId:state.videoId},'success');if(typeof Vimeo==='undefined'){debug('❌ Vimeo Player API não carregada',null,'error');showNotification('Erro ao carregar player de vídeo','error');return!1}
try{state.player=new Vimeo.Player($iframe[0]);debug('✅ Player Vimeo inicializado',null,'success')}catch(error){debug('❌ Erro ao inicializar player',{error:error.message},'error');return!1}
state.player.getDuration().then(function(duration){state.videoDuration=duration;debug('⏱️ Duração obtida',{seconds:duration,formatted:formatTime(duration)},'success')}).catch(function(error){debug('❌ Erro ao obter duração',{error:error.message},'error')});setupPlayerEvents();return!0}
function setupPlayerEvents(){if(!state.player){debug('❌ Player não disponível para eventos',null,'error');return}
debug('🔧 Configurando event listeners',null,'info');state.player.on('timeupdate',function(data){state.currentTime=data.seconds;if(state.videoDuration>0){state.progressPercentage=(data.seconds/state.videoDuration)*100;const progressInt=Math.floor(state.progressPercentage/5)*5;if(progressInt!==state.lastDebugPercentage&&progressInt>0){state.lastDebugPercentage=progressInt;debug(`📊 Progresso: ${progressInt}%`,{tempo:formatTime(state.currentTime),duração:formatTime(state.videoDuration),percentual:state.progressPercentage.toFixed(2)+'%'},'log')}
if(state.progressPercentage>=CONFIG.completionThreshold&&!state.completionRecorded){debug(`⚡ THRESHOLD ${CONFIG.completionThreshold}% ATINGIDO!`,{tempo:formatTime(state.currentTime),percentual:state.progressPercentage.toFixed(2)+'%'},'success');recordLessonCompletion()}
autoSaveProgress()}});state.player.on('play',function(){debug('▶️ Reprodução iniciada',null,'info')});state.player.on('pause',function(){debug('⏸️ Vídeo pausado',{tempo:formatTime(state.currentTime),percentual:state.progressPercentage.toFixed(2)+'%'},'warning')});state.player.on('ended',function(){debug('✅ Vídeo finalizado',{duração:formatTime(state.videoDuration)},'success');if(!state.completionRecorded){debug('⚡ Forçando registro (vídeo finalizado)',null,'warning');recordLessonCompletion()}});state.player.on('error',function(error){debug('❌ Erro no player',{error},'error');showNotification('Erro no player de vídeo','error')});debug('✅ Event listeners configurados',null,'success')}
function autoSaveProgress(){const now=Date.now();const timeSinceLastSave=now-state.lastSavedProgress;if(timeSinceLastSave>=CONFIG.autoSaveInterval){state.lastSavedProgress=now;if(state.progressPercentage>5&&state.progressPercentage<CONFIG.completionThreshold){debug('💾 Auto-salvando progresso',{percentual:state.progressPercentage.toFixed(2)+'%'},'info')}}}
function recordLessonCompletion(){if(state.completionRecorded){debug('⚠️ Conclusão já registrada',null,'warning');return}
state.completionRecorded=!0;debug('🔄 Iniciando registro de conclusão',null,'info');if(!state.lessonSlug||!state.lessonId||!state.moduleId){debug('❌ Dados da aula incompletos',{lessonSlug:state.lessonSlug||'MISSING',lessonId:state.lessonId||'MISSING',moduleId:state.moduleId||'MISSING'},'error');state.completionRecorded=!1;showNotification('Erro: Dados da aula não encontrados','error');return}
const requestData={lesson_slug:state.lessonSlug,lesson_id:state.lessonId,module_id:state.moduleId,progress_percentage:100,completed_at:new Date().toISOString(),video_duration:state.videoDuration,watch_time:state.currentTime,video_id:state.videoId};debug('📤 Enviando dados AJAX',requestData,'info');sendCompletionRequest(requestData)}
function sendCompletionRequest(data,attempt=1){$.ajax({url:CONFIG.ajaxEndpoint,type:'POST',contentType:'application/json',dataType:'json',data:JSON.stringify(data),timeout:CONFIG.ajaxTimeout,headers:{'X-Requested-With':'XMLHttpRequest'},success:function(response){handleCompletionSuccess(response)},error:function(jqXHR,textStatus,errorThrown){handleCompletionError(jqXHR,textStatus,errorThrown,data,attempt)}})}
function handleCompletionSuccess(response){debug('✅ SUCESSO! Conclusão registrada',response,'success');if(response.success){const reward=response.reward||0;$('body').addClass('lesson-completed');showCompletionBadge(reward);showNotification(`Aula finalizada! Você ganhou D$ ${reward}`,'success');updatePageCompletion(reward)}else{debug('⚠️ Resposta com erro',response,'warning');showNotification(response.message||'Erro ao registrar conclusão','warning')}}
function handleCompletionError(jqXHR,textStatus,errorThrown,data,attempt){debug('❌ Erro na requisição AJAX',{attempt:attempt,status:jqXHR.status,statusText:textStatus,error:errorThrown,response:jqXHR.responseJSON},'error');if(attempt<CONFIG.retryAttempts){const nextAttempt=attempt+1;debug(`🔄 Tentando novamente (${nextAttempt}/${CONFIG.retryAttempts})`,null,'warning');setTimeout(function(){sendCompletionRequest(data,nextAttempt)},CONFIG.retryDelay)}else{debug('❌ Todas as tentativas falharam',null,'error');state.completionRecorded=!1;showNotification('Erro ao registrar conclusão. Tente novamente mais tarde.','error')}}
function showCompletionBadge(reward){const $badge=$(`
            <div class="lesson-completion-modal" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.75);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
                animation: fadeIn 0.3s ease-out;
            ">
                <div class="lesson-completion-badge" style="
                    background: linear-gradient(135deg, var(--beaba-success) 0%, var(--brand-cyan) 100%);
                    color: var(--white);
                    padding: var(--space-12);
                    border-radius: var(--radius-super-xl);
                    box-shadow: var(--shadow-xl);
                    text-align: center;
                    max-width: 500px;
                    animation: slideInScale 0.5s ease-out;
                ">
                    <div style="font-size: var(--text-6xl); margin-bottom: var(--space-6);">🎉</div>
                    <h2 style="
                        margin: 0 0 var(--space-3) 0;
                        font-size: var(--text-4xl);
                        font-weight: var(--font-black);
                    ">Aula Finalizada!</h2>
                    <p style="
                        margin: 0 0 var(--space-6) 0;
                        font-size: var(--text-base);
                        opacity: 0.95;
                    ">Parabéns por completar a aula com sucesso!</p>
                    <div style="
                        background: rgba(255, 255, 255, 0.2);
                        padding: var(--space-6);
                        border-radius: var(--radius-xl);
                        margin-bottom: var(--space-6);
                    ">
                        <div style="
                            font-size: var(--text-xs);
                            font-weight: var(--font-extrabold);
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            margin-bottom: var(--space-2);
                            opacity: 0.9;
                        ">RECOMPENSA GANHA</div>
                        <div style="
                            font-size: var(--text-5xl);
                            font-weight: var(--font-black);
                            color: var(--beaba-yellow);
                        ">D$ ${reward}</div>
                    </div>
                    <button class="btn btn-primary" onclick="$(this).closest('.lesson-completion-modal').fadeOut(300, function() { $(this).remove(); });" style="
                        background: var(--white);
                        color: var(--brand-cyan);
                        border: none;
                    ">
                        CONTINUAR
                    </button>
                </div>
            </div>
        `);$('body').append($badge);debug('🎊 Badge de conclusão exibido',{reward},'success')}
function updatePageCompletion(reward){const $header=$('.lesson-page-header');if($header.length&&!$header.find('.lesson-completion-tag').length){const $tag=$(`
                <div class="lesson-completion-tag" style="
                    display: inline-block;
                    background: var(--beaba-success);
                    color: var(--white);
                    padding: var(--space-2) var(--space-4);
                    border-radius: var(--radius-full);
                    font-size: var(--text-xs);
                    font-weight: var(--font-extrabold);
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-left: var(--space-4);
                    vertical-align: middle;
                ">
                    ✅ CONCLUÍDA
                </div>
            `);$header.find('.lesson-page-title').append($tag)}
const $ctaCard=$('.lesson-cta-section, .lesson-action-card');if($ctaCard.length&&!$ctaCard.find('.lesson-completion-message').length){const $message=$(`
                <div class="lesson-completion-message" style="
                    margin-top: var(--space-6);
                    padding: var(--space-4);
                    background: var(--brand-cyan-light);
                    border-left: 4px solid var(--brand-cyan);
                    border-radius: var(--radius-lg);
                    color: var(--brand-cyan-dark);
                    font-size: var(--text-sm);
                    font-weight: var(--font-semibold);
                ">
                    <strong>✅ Aula concluída com sucesso!</strong><br>
                    Você ganhou <strong>D$ ${reward}</strong>. Continue para o próximo desafio!
                </div>
            `);$ctaCard.append($message)}
debug('📄 Página atualizada',{reward},'success')}
function showNotification(message,type='info'){const icons={success:'✅',error:'❌',warning:'⚠️',info:'ℹ️'};const colors={success:'var(--beaba-success)',error:'var(--feedback-error)',warning:'var(--feedback-warning)',info:'var(--feedback-info)'};const icon=icons[type]||icons.info;const bgColor=colors[type]||colors.info;if(!elementExists('#lesson-toast-container')){$('body').append(`
                <div id="lesson-toast-container" style="
                    position: fixed;
                    top: var(--space-8);
                    right: var(--space-8);
                    z-index: 9999;
                    display: flex;
                    flex-direction: column;
                    gap: var(--space-3);
                "></div>
            `)}
const $toast=$(`
            <div class="lesson-toast lesson-toast-${type}" style="
                background: ${bgColor};
                color: var(--white);
                padding: var(--space-4) var(--space-6);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow-lg);
                display: flex;
                align-items: center;
                gap: var(--space-3);
                min-width: 300px;
                max-width: 400px;
                font-size: var(--text-sm);
                font-weight: var(--font-semibold);
                animation: slideInRight 0.3s ease-out;
            ">
                <span style="font-size: var(--text-2xl);">${icon}</span>
                <span style="flex: 1;">${message}</span>
                <button onclick="$(this).closest('.lesson-toast').fadeOut(200, function() { $(this).remove(); });" style="
                    background: none;
                    border: none;
                    color: var(--white);
                    font-size: var(--text-xl);
                    cursor: pointer;
                    opacity: 0.7;
                    padding: 0;
                    width: 24px;
                    height: 24px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                " aria-label="Fechar">×</button>
            </div>
        `);$('#lesson-toast-container').append($toast);setTimeout(function(){$toast.fadeOut(300,function(){$(this).remove()})},5000);debug(`Toast: ${type}`,{message},'log')}
function initPageInteractions(){debug('🖱️ Configurando interações da página',null,'info');$(document).on('click','.lesson-back-btn',function(e){debug('← Botão voltar clicado',null,'log')});$(document).on('click','.lesson-action-btn',function(e){debug('→ Botão de ação clicado',{href:$(this).attr('href')},'log')});debug('✅ Interações configuradas',null,'success')}
function injectAnimations(){if(elementExists('#lesson-animations'))return;const $style=$(`
            <style id="lesson-animations">
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }

                @keyframes slideInScale {
                    from {
                        opacity: 0;
                        transform: scale(0.8) translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: scale(1) translateY(0);
                    }
                }

                @keyframes slideInRight {
                    from {
                        opacity: 0;
                        transform: translateX(100%);
                    }
                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                }

                /* Smooth scroll */
                html {
                    scroll-behavior: smooth;
                }

                /* Completion state styles */
                body.lesson-completed .lesson-video-container {
                    border: 3px solid var(--beaba-success);
                }

                body.lesson-completed .lesson-reward-card {
                    background: linear-gradient(135deg, var(--beaba-success) 0%, var(--brand-cyan) 100%);
                }
            </style>
        `);$('head').append($style)}
function exposeDebugAPI(){window.lessonDebug={getState:function(){return{...state,videoDurationFormatted:formatTime(state.videoDuration),currentTimeFormatted:formatTime(state.currentTime),progressPercentage:state.progressPercentage.toFixed(2)+'%'}},resetCompletion:function(){state.completionRecorded=!1;state.lastDebugPercentage=0;$('body').removeClass('lesson-completed');$('.lesson-completion-tag').remove();$('.lesson-completion-message').remove();debug('🔄 Conclusão resetada (debug)',null,'warning');return'Completion reset successfully'},forceCompletion:function(){debug('⚡ FORÇANDO conclusão (debug mode)',null,'warning');state.completionRecorded=!1;recordLessonCompletion();return'Forcing completion...'},toggleDebug:function(){CONFIG.debugEnabled=!CONFIG.debugEnabled;const status=CONFIG.debugEnabled?'ATIVADO':'DESATIVADO';console.log(`%c[AULA] Debug ${status}`,'color: #F59E0B; font-weight: bold;');return `Debug ${status}`},getPlayer:function(){if(!state.player)return'Player not initialized';return state.player},testNotification:function(type='success'){showNotification('Esta é uma notificação de teste',type);return'Notification shown'},getConfig:function(){return CONFIG}};debug('🔧 Debug API exposta',{accessVia:'window.lessonDebug',methods:Object.keys(window.lessonDebug)},'info')}
function init(){debug('🚀 Inicializando módulo de aula',null,'success');initConfig();injectAnimations();const hasLessonData=loadLessonData();if(!hasLessonData){debug('⚠️ Dados da aula não encontrados - funcionalidades limitadas',null,'warning')}
const videoInitialized=initVideoTracking();if(!videoInitialized){debug('⚠️ Tracking de vídeo não disponível',null,'warning')}
initPageInteractions();exposeDebugAPI();debug('✅ Módulo inicializado com sucesso',{lessonData:hasLessonData,videoTracking:videoInitialized,debugAPI:'window.lessonDebug'},'success')}
$(document).ready(function(){init()})})(jQuery);$(document).ready(function(){$('a[href^="#"]').on('click',function(e){e.preventDefault();const target=$(this.getAttribute('href'));if(target.length){$('html, body').animate({scrollTop:target.offset().top-80},500)}});$('.modulo-concluido-alert-btn').on('click',function(e){e.preventDefault();$(this).addClass('animate-pulse');setTimeout(()=>{$(this).removeClass('animate-pulse');window.location.href='#teste-absorcao'},300)});$('.modulo-concluido-back-link').on('click',function(e){e.preventDefault();window.history.back()})});$(document).ready(function(){$('a[href^="#"]').on('click',function(e){e.preventDefault();const target=$(this.getAttribute('href'));if(target.length){$('html, body').stop().animate({scrollTop:target.offset().top-80},600)}})});$(document).ready(function(){initializeRatingButton();initializePageActions()});function initializeRatingButton(){$('#rateModuleBtn').on('click',function(e){e.preventDefault();showRatingModal()})}
function showRatingModal(){const modalHTML=`
        <div class="rating-modal-overlay" id="ratingModalOverlay">
            <div class="rating-modal">
                <div class="rating-modal-header">
                    <h2 class="rating-modal-title">Avalie Este Módulo</h2>
                    <button class="rating-modal-close" id="closeRatingBtn" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="rating-modal-body">
                    <p class="rating-modal-instruction">Como foi sua experiência com este módulo?</p>

                    <div class="rating-stars" id="modalRatingStars">
                        <i class="fas fa-star" data-rating="1"></i>
                        <i class="fas fa-star" data-rating="2"></i>
                        <i class="fas fa-star" data-rating="3"></i>
                        <i class="fas fa-star" data-rating="4"></i>
                        <i class="fas fa-star" data-rating="5"></i>
                    </div>

                    <textarea
                        id="ratingComment"
                        class="rating-comment"
                        placeholder="Deixe um comentário sobre o módulo (opcional)"
                        rows="4"
                    ></textarea>
                </div>

                <div class="rating-modal-footer">
                    <button class="btn btn-secondary" id="cancelRatingBtn" type="button">Cancelar</button>
                    <button class="btn btn-orange" id="submitRatingBtn" type="button" disabled>Enviar Avaliação</button>
                </div>
            </div>
        </div>
    `;$('body').append(modalHTML);const $modal=$('#ratingModalOverlay');const $stars=$('#modalRatingStars i');const $closeBtn=$('#closeRatingBtn');const $cancelBtn=$('#cancelRatingBtn');const $submitBtn=$('#submitRatingBtn');const $commentInput=$('#ratingComment');let selectedRating=0;$stars.on('mouseenter',function(){const hoverRating=$(this).data('rating');highlightStars($stars,hoverRating,!0)});$stars.on('click',function(){selectedRating=$(this).data('rating');highlightStars($stars,selectedRating,!1);$submitBtn.prop('disabled',!1)});$('#modalRatingStars').on('mouseleave',function(){highlightStars($stars,selectedRating,!1)});function closeModal(){$modal.fadeOut(200,function(){$modal.remove()})}
$closeBtn.on('click',closeModal);$cancelBtn.on('click',closeModal);$submitBtn.on('click',function(){const comment=$commentInput.val();submitRating(selectedRating,comment);closeModal()});$modal.on('click',function(e){if($(e.target).is(this)){closeModal()}})}
function highlightStars($stars,rating,isHover=!1){$stars.each(function(index){const $star=$(this);const starRating=index+1;if(starRating<=rating){$star.addClass(isHover?'hover':'active').removeClass(isHover?'active':'hover')}else{$star.removeClass('hover active')}})}
async function submitRating(rating,comment){const moduleSlug=$('.modulo-review-back-link').attr('href').split('/')[3];try{const response=await $.ajax({url:'/app/modulos/'+moduleSlug+'/rating',type:'POST',contentType:'application/json',data:JSON.stringify({rating:rating,comment:comment||null})});if(response.success){showNotification('success','🌟 Obrigado!','Sua avaliação foi registrada.')}else{showNotification('error','❌ Erro',response.error||'Erro ao salvar avaliação.')}}catch(error){console.error('Rating submission error:',error);showNotification('error','❌ Erro de Conexão','Verifique sua conexão e tente novamente.')}}
function initializePageActions(){$('.modulo-review-lesson-btn').on('click',function(){return!0});$('.modulo-review-test-btn').on('click',function(){return!0});$('.modulo-review-resource-btn').on('click',function(){return!0})}
function showNotification(type,title,message){if(window.BeabaDS&&window.BeabaDS.toast){window.BeabaDS.toast.show(type,title,message)}else{console.log(type+': '+title+' - '+message)}};$(document).ready(function(){const modalOverlay=$('#guardianModalOverlay');const modal=$('.guardian-modal');const openBtn=$('#openGuardianModal');const closeBtn=$('#closeGuardianModal');const cancelBtn=$('#cancelGuardianModal');const form=$('#guardianForm');openBtn.on('click',function(e){e.preventDefault();modalOverlay.addClass('active');setTimeout(()=>$('#guardian_name').focus(),300)});function closeModal(){modalOverlay.removeClass('active');form[0].reset();clearErrors()}
closeBtn.on('click',closeModal);cancelBtn.on('click',closeModal);modalOverlay.on('click',function(e){if(e.target===this){closeModal()}});$('#guardian_name').on('blur',function(){validateName($(this).val())});$('#guardian_email').prop('disabled',!0).css('cursor','not-allowed');$('#guardian_phone').on('input',function(){formatPhoneMask($(this))});$('#guardian_phone').on('blur',function(){validatePhone($(this).val())});function formatPhoneMask(element){let value=element.val().replace(/\D/g,'');if(value.length===0){element.val('');return}
if(value.length>11){value=value.slice(0,11)}
let formatted='';if(value.length>0){formatted='('+value.substring(0,2)}
if(value.length>2){formatted+=') '+value.substring(2,7)}
if(value.length>7){formatted+='-'+value.substring(7,11)}
element.val(formatted)}
function validateName(name){const helpText=$('#guardian_name').siblings('.guardian-form-help');if(!name.trim()){helpText.removeClass('success').addClass('error').text('✗ Nome é obrigatório');return!1}
if(name.trim().length<3){helpText.removeClass('success').addClass('error').text('✗ Nome deve ter pelo menos 3 caracteres');return!1}
helpText.removeClass('error').addClass('success').text('✓ Nome válido');return!0}
function validateEmail(email){const helpText=$('#guardian_email').siblings('.guardian-form-help');const emailRegex=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;if(!email.trim()){helpText.removeClass('success').addClass('error').text('✗ Email é obrigatório');return!1}
if(!emailRegex.test(email)){helpText.removeClass('success').addClass('error').text('✗ Email inválido');return!1}
helpText.removeClass('error').addClass('success').text('✓ Email válido');return!0}
function validatePhone(phone){const helpText=$('#guardian_phone').siblings('.guardian-form-help');if(!phone.trim()){helpText.removeClass('success error').text('Formato: (11) 98765-4321');return!0}
const phoneRegex=/^\(\d{2}\)\s?\d{4,5}-?\d{4}$/;if(!phoneRegex.test(phone)){helpText.removeClass('success').addClass('error').text('✗ Formato inválido');return!1}
helpText.removeClass('error').addClass('success').text('✓ Telefone válido');return!0}
function clearErrors(){$('.guardian-form-help').removeClass('success error').text('')}
form.on('submit',function(e){e.preventDefault();const name=$('#guardian_name').val();const phone=$('#guardian_phone').val();const isNameValid=validateName(name);const isPhoneValid=validatePhone(phone);if(!isNameValid||!isPhoneValid){showError('Por favor, corrija os erros no formulário');return}
const formData=new FormData(form[0]);const submitBtn=form.find('button[type="submit"]');submitBtn.prop('disabled',!0).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');$.ajax({url:form.attr('action'),method:'POST',data:formData,processData:!1,contentType:!1,dataType:'json',success:function(response){if(response.success){showSuccess(response.message||'Dados do responsável atualizados com sucesso!');setTimeout(()=>{closeModal();location.reload()},1500)}else{showError(response.message||'Erro ao atualizar dados');submitBtn.prop('disabled',!1).html('<i class="fas fa-check"></i> Salvar Alterações')}},error:function(xhr,status,error){console.error('AJAX Error:',error);showError('Erro ao conectar com o servidor. Tente novamente.');submitBtn.prop('disabled',!1).html('<i class="fas fa-check"></i> Salvar Alterações')}})});function showSuccess(message){const alert=$(`
            <div class="guardian-alert guardian-alert-success">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `);$('.guardian-alert').remove();form.prepend(alert);setTimeout(()=>{alert.fadeOut(300,function(){$(this).remove()})},3000);$('html, body').animate({scrollTop:alert.offset().top-100},300)}
function showError(message){const alert=$(`
            <div class="guardian-alert guardian-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
                <button type="button" class="guardian-alert-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);$('.guardian-alert').remove();form.prepend(alert);alert.find('.guardian-alert-close').on('click',function(){alert.fadeOut(300,function(){$(this).remove()})});setTimeout(()=>{alert.fadeOut(300,function(){$(this).remove()})},5000);$('html, body').animate({scrollTop:alert.offset().top-100},300)}
$(document).on('keydown',function(e){if(e.key==='Escape'&&modalOverlay.hasClass('active')){closeModal()}});if(!$('#guardianAlertStyles').length){const alertStyles=`
            .guardian-alert {
                background-color: rgba(255, 107, 107, 0.1);
                border-left: 4px solid #ff6b6b;
                border-radius: 8px;
                padding: 12px 16px;
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 14px;
                color: #ff6b6b;
                animation: slideDown 0.3s ease-in-out;
            }

            .guardian-alert-success {
                background-color: rgba(16, 185, 129, 0.1);
                border-left-color: #10B981;
                color: #10B981;
            }

            .guardian-alert-error {
                background-color: rgba(255, 107, 107, 0.1);
                border-left-color: #ff6b6b;
                color: #ff6b6b;
            }

            .guardian-alert i {
                font-size: 16px;
                flex-shrink: 0;
            }

            .guardian-alert-close {
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-left: auto;
            }

            .guardian-alert-close:hover {
                opacity: 0.7;
            }

            @keyframes slideDown {
                from {
                    transform: translateY(-10px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        `;$('<style>').attr('id','guardianAlertStyles').text(alertStyles).appendTo('head')}});$(document).ready(function(){const modalOverlay=$('#securityModalOverlay');const modal=$('.security-modal');const openBtn=$('#openSecurityModal');const closeBtn=$('#closeSecurityModal');const cancelBtn=$('#cancelSecurityModal');const form=$('#changePasswordForm');const newPasswordInput=$('#new_password');const confirmPasswordInput=$('#confirm_password');const toggleButtons=$('.security-toggle-password');const requirements={length:'#req-length',uppercase:'#req-uppercase',lowercase:'#req-lowercase',number:'#req-number',special:'#req-special'};openBtn.on('click',function(e){e.preventDefault();modalOverlay.addClass('active');setTimeout(()=>$('#current_password').focus(),300)});function closeModal(){modalOverlay.removeClass('active');form[0].reset();clearRequirements()}
closeBtn.on('click',closeModal);cancelBtn.on('click',closeModal);modalOverlay.on('click',function(e){if(e.target===this){closeModal()}});toggleButtons.on('click',function(e){e.preventDefault();const targetId=$(this).data('target');const input=$(`#${targetId}`);const icon=$(this).find('i');if(input.attr('type')==='password'){input.attr('type','text');icon.removeClass('fa-eye').addClass('fa-eye-slash')}else{input.attr('type','password');icon.removeClass('fa-eye-slash').addClass('fa-eye')}});newPasswordInput.on('input',function(){const password=$(this).val();validatePasswordRequirements(password);validatePasswordMatch()});confirmPasswordInput.on('input',function(){validatePasswordMatch()});function validatePasswordRequirements(password){if(password.length>=8){$(requirements.length).addClass('met')}else{$(requirements.length).removeClass('met')}
if(/[A-Z]/.test(password)){$(requirements.uppercase).addClass('met')}else{$(requirements.uppercase).removeClass('met')}
if(/[a-z]/.test(password)){$(requirements.lowercase).addClass('met')}else{$(requirements.lowercase).removeClass('met')}
if(/\d/.test(password)){$(requirements.number).addClass('met')}else{$(requirements.number).removeClass('met')}
if(/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)){$(requirements.special).addClass('met')}else{$(requirements.special).removeClass('met')}}
function validatePasswordMatch(){const newPassword=newPasswordInput.val();const confirmPassword=confirmPasswordInput.val();const helpText=confirmPasswordInput.siblings('.security-form-help');if(!confirmPassword){helpText.removeClass('success error').text('');return}
if(newPassword===confirmPassword){helpText.removeClass('error').addClass('success').text('✓ Senhas coincidem')}else{helpText.removeClass('success').addClass('error').text('✗ Senhas não coincidem')}}
function clearRequirements(){Object.values(requirements).forEach(selector=>{$(selector).removeClass('met')});$('.security-form-help').removeClass('success error').text('')}
form.on('submit',function(e){e.preventDefault();const currentPassword=$('#current_password').val();const newPassword=newPasswordInput.val();const confirmPassword=confirmPasswordInput.val();if(!currentPassword||!newPassword||!confirmPassword){showFormError('Preencha todos os campos');return}
if(newPassword!==confirmPassword){showFormError('As novas senhas não coincidem');return}
if(!isPasswordValid(newPassword)){showFormError('A senha não atende aos requisitos de segurança');return}
if(currentPassword===newPassword){showFormError('A nova senha deve ser diferente da atual');return}
const submitBtn=form.find('button[type="submit"]');submitBtn.prop('disabled',!0).html('<i class="fas fa-spinner fa-spin"></i> Alterando...');const formData=new FormData(form[0]);$.ajax({url:form.attr('action'),method:'POST',data:formData,processData:!1,contentType:!1,dataType:'json',success:function(response){if(response.success){showFormSuccess(response.message||'Senha alterada com sucesso!');setTimeout(()=>{closeModal()},1500)}else{showFormError(response.message||'Erro ao alterar senha');submitBtn.prop('disabled',!1).html('<i class="fas fa-check"></i> Alterar Senha')}},error:function(xhr,status,error){console.error('AJAX Error:',error);showFormError('Erro ao conectar com o servidor. Tente novamente.');submitBtn.prop('disabled',!1).html('<i class="fas fa-check"></i> Alterar Senha')}})});function isPasswordValid(password){const hasLength=password.length>=8;const hasUppercase=/[A-Z]/.test(password);const hasLowercase=/[a-z]/.test(password);const hasNumber=/\d/.test(password);const hasSpecial=/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);return hasLength&&hasUppercase&&hasLowercase&&hasNumber&&hasSpecial}
function showFormSuccess(message){const alert=$(`
            <div class="security-alert security-alert-success">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `);$('.security-alert').remove();form.prepend(alert);setTimeout(()=>{alert.fadeOut(300,function(){$(this).remove()})},3000);$('html, body').animate({scrollTop:alert.offset().top-100},300)}
function showFormError(message){const alert=$(`
            <div class="security-alert security-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
                <button type="button" class="security-alert-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);$('.security-alert').remove();form.prepend(alert);alert.find('.security-alert-close').on('click',function(){alert.fadeOut(300,function(){$(this).remove()})});setTimeout(()=>{alert.fadeOut(300,function(){$(this).remove()})},5000);$('html, body').animate({scrollTop:alert.offset().top-100},300)}
$(document).on('keydown',function(e){if(e.key==='Escape'&&modalOverlay.hasClass('active')){closeModal()}});if(!$('#securityAlertStyles').length){const alertStyles=`
            .security-alert {
                background-color: rgba(255, 107, 107, 0.1);
                border-left: 4px solid #ff6b6b;
                border-radius: 8px;
                padding: 12px 16px;
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 14px;
                color: #ff6b6b;
                animation: slideDown 0.3s ease-in-out;
            }

            .security-alert-success {
                background-color: rgba(16, 185, 129, 0.1);
                border-left-color: #10B981;
                color: #10B981;
            }

            .security-alert-error {
                background-color: rgba(255, 107, 107, 0.1);
                border-left-color: #ff6b6b;
                color: #ff6b6b;
            }

            .security-alert i {
                font-size: 16px;
                flex-shrink: 0;
            }

            .security-alert-close {
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-left: auto;
            }

            .security-alert-close:hover {
                opacity: 0.7;
            }

            @keyframes slideDown {
                from {
                    transform: translateY(-10px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        `;$('<style>').attr('id','securityAlertStyles').text(alertStyles).appendTo('head')}});$(document).ready(function(){$('.profile-edit-icon').on('click',function(){});$('a[href^="#"]').on('click',function(e){e.preventDefault();const target=$(this.getAttribute('href'));if(target.length){$('html, body').animate({scrollTop:target.offset().top-80},500)}});$('.profile-logs-list').css({'scrollbar-width':'thin','scrollbar-color':'var(--brand-orange) var(--gray-200)'});const currentPage=window.location.pathname;$('.profile-nav-link').each(function(){if($(this).attr('href')===currentPage){$(this).css('color','var(--brand-orange)')}})});$(document).ready(function(){if(typeof window.progressChartData==='undefined'){console.error('Dados do gráfico não encontrados');return}
const chartData=window.progressChartData;if(typeof Chart==='undefined'){console.error('Chart.js não foi carregado corretamente');return}
const chartCanvas=document.getElementById('progressChart');if(!chartCanvas){console.error('Canvas do gráfico não encontrado');return}
const ctx=chartCanvas.getContext('2d');new Chart(ctx,{type:'line',data:{labels:chartData.labels,datasets:[{label:'Aulas Completadas',data:chartData.lessons,borderColor:'#F26522',backgroundColor:'rgba(242, 101, 34, 0.1)',borderWidth:2,fill:!0,tension:0.4,pointRadius:4,pointBackgroundColor:'#F26522',pointBorderColor:'#fff',pointBorderWidth:2,pointHoverRadius:6,pointHoverBackgroundColor:'#F26522'},{label:'Testes Aprovados',data:chartData.tests,borderColor:'#0096B4',backgroundColor:'rgba(0, 150, 180, 0.1)',borderWidth:2,fill:!0,tension:0.4,pointRadius:4,pointBackgroundColor:'#0096B4',pointBorderColor:'#fff',pointBorderWidth:2,pointHoverRadius:6,pointHoverBackgroundColor:'#0096B4'}]},options:{responsive:!0,maintainAspectRatio:!1,interaction:{mode:'index',intersect:!1},plugins:{legend:{display:!0,position:'top',labels:{font:{size:14,weight:'bold'},padding:15,usePointStyle:!0,boxHeight:6,color:getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim()||'#1F2937'}},tooltip:{enabled:!0,backgroundColor:'rgba(31, 41, 55, 0.8)',titleColor:'#fff',bodyColor:'#fff',borderColor:'rgba(255, 255, 255, 0.2)',borderWidth:1,padding:12,displayColors:!0,callbacks:{label:function(context){let label=context.dataset.label||'';if(label){label+=': '}
if(context.parsed.y!==null){label+=Math.round(context.parsed.y)}
return label}}}},scales:{y:{beginAtZero:!0,ticks:{stepSize:1,font:{size:12},color:getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim()||'#6B7280'},grid:{color:'rgba(107, 114, 128, 0.1)',drawBorder:!1}},x:{ticks:{font:{size:12},color:getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim()||'#6B7280'},grid:{display:!1,drawBorder:!1}}}}});console.log('Gráfico de progresso inicializado com sucesso')});document.addEventListener('DOMContentLoaded',function(){initializeRankingPage()});function initializeRankingPage(){animateProgressBars();setupCardInteractions();initializeTooltips()}
function animateProgressBars(){const progressFills=document.querySelectorAll('.ranking-progress-fill, .ranking-progress-bar .ranking-progress-fill');progressFills.forEach((fill)=>{const width=fill.style.width||'0%';fill.style.width='0%';setTimeout(()=>{fill.style.width=width},100)})}
function setupCardInteractions(){const rankingCards=document.querySelectorAll('.ranking-card');rankingCards.forEach((card)=>{card.addEventListener('mouseenter',function(){this.style.transform='translateY(-4px)'});card.addEventListener('mouseleave',function(){this.style.transform='translateY(0)'})})}
function initializeTooltips(){const tooltipElements=document.querySelectorAll('[data-tooltip]');tooltipElements.forEach((element)=>{const tooltipText=element.getAttribute('data-tooltip');const tooltip=document.createElement('div');tooltip.className='tooltip';tooltip.textContent=tooltipText;element.parentNode.insertBefore(tooltip,element.nextSibling)})}
function formatPoints(points){return new Intl.NumberFormat('pt-BR').format(points)}
function formatPercentage(percentage){return percentage.toFixed(1).replace('.',',')+'%'}
function smoothScroll(selector){const element=document.querySelector(selector);if(element){element.scrollIntoView({behavior:'smooth',block:'start'})}}
document.querySelectorAll('.action-btn').forEach((btn)=>{btn.addEventListener('click',function(e){const href=this.getAttribute('href');if(!href.startsWith('http')&&href!=='#'){this.style.opacity='0.7';setTimeout(()=>{this.style.opacity='1'},200)}})});function updateProgress(){const totalQuestions=parseInt(document.getElementById('totalQuestions').textContent);const answeredCount=document.querySelectorAll('.question-radio:checked').length;document.getElementById('questionsAnswered').textContent=answeredCount;document.getElementById('progressBar').style.width=(answeredCount/totalQuestions)*100+'%'}
document.querySelectorAll('.question-radio').forEach(radio=>{radio.addEventListener('change',updateProgress)});const testeForm=document.getElementById('testeForm');if(testeForm){testeForm.addEventListener('submit',async function(e){e.preventDefault();const totalQuestions=parseInt(document.querySelector('[name="total_questions"]').value);const formData=new FormData(this);const responses={};let firstUnansweredIndex=-1;for(let i=0;i<totalQuestions;i++){const value=formData.get(`responses[${i}]`);if(!value){if(firstUnansweredIndex===-1){firstUnansweredIndex=i}}else{responses[i]=value}}
if(firstUnansweredIndex!==-1){if(window.BeabaDS&&window.BeabaDS.toast){BeabaDS.toast.show('warning','⚠️ Questões não respondidas!','Responda todas as questões antes de enviar o teste.')}else{console.warn('Por favor, responda todas as questões antes de enviar.')}
const unansweredCard=document.querySelector(`.test-question-card[data-question-index="${firstUnansweredIndex}"]`);if(unansweredCard){unansweredCard.classList.add('unanswered');setTimeout(()=>{unansweredCard.scrollIntoView({behavior:'smooth',block:'center'})},100);setTimeout(()=>{unansweredCard.classList.remove('unanswered')},4000)}
return}
const data={module_slug:formData.get('module_slug'),total_questions:totalQuestions,responses:responses};try{const submitBtn=document.getElementById('submitBtn');submitBtn.disabled=!0;submitBtn.innerHTML='⏳ Processando...';const baseUrl=document.body.getAttribute('data-base')||'/app/';const submitUrl=baseUrl+'prova/submit';const response=await fetch(submitUrl,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});const result=await response.json();if(result.success){if(window.BeabaDS&&window.BeabaDS.toast){BeabaDS.toast.show('success','🎉 Parabéns!',`Sua pontuação: ${result.score}%`)}
setTimeout(()=>{const baseUrl=document.body.getAttribute('data-base')||'/app/';window.location.href=result.redirect_url||(baseUrl+'modulos')},1500)}else{if(window.BeabaDS&&window.BeabaDS.toast){BeabaDS.toast.show('error','❌ Erro',result.error||'Erro ao processar o teste. Tente novamente.')}else{console.error(result.error||'Erro ao processar o teste. Tente novamente.')}
submitBtn.disabled=!1;submitBtn.innerHTML='✓ ENVIAR TESTE'}}catch(error){console.error('Erro:',error);if(window.BeabaDS&&window.BeabaDS.toast){BeabaDS.toast.show('error','❌ Erro de Conexão','Verifique sua conexão e tente novamente.')}else{console.error('Erro ao enviar o teste. Tente novamente.')}
submitBtn.disabled=!1;submitBtn.innerHTML='✓ ENVIAR TESTE'}});document.addEventListener('beaba:dsReady',function(){console.log('Beabá Design System ready for teste page')})}