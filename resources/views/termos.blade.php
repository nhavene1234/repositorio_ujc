<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Termos e Condições | {{ config('app.name', 'Repositório UJC') }}</title>
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php $contacto = 'nelsonnhavenee@gmail.com'; @endphp

    <header class="uj-publico-topo">
        <div class="uj-wrap">
            <a href="{{ url('/') }}" class="uj-logo">
                <img src="{{ asset('img/ujc-monograma.png') }}" alt="UJC">
                <span class="uj-logo-texto">Repositório</span>
            </a>
            @auth
                <a href="{{ route('documentos.index') }}" class="uj-link">Voltar aos documentos</a>
            @else
                <a href="{{ route('login') }}" class="uj-link">Entrar</a>
            @endauth
        </div>
    </header>

    <main class="uj-texto">
        <h1>Termos e Condições</h1>
        <p class="data">Última actualização: 12 de Novembro de 2026</p>

        <h2>1. O que é o Repositório</h2>
        <p>O Repositório UJC é uma iniciativa de estudantes da Universidade Joaquim Chissano para partilhar material de apoio ao estudo, como exames, testes e fichas de anos anteriores. Não substitui o material oficial das cadeiras.</p>

        <h2>2. A tua conta</h2>
        <p>Para usar o Repositório precisas de uma conta, com dados verdadeiros. És responsável pela tua palavra-passe e por tudo o que for feito com a tua conta. Cada pessoa deve ter uma só conta.</p>

        <h2>3. O que podes partilhar</h2>
        <p>Podes partilhar material de estudo que tens o direito de partilhar, como trabalhos teus ou material cuja circulação é permitida. Ao partilhar, declaras que tens esse direito e autorizas o Repositório a guardar o material e a disponibilizá-lo aos outros utilizadores registados.</p>

        <h2>4. O que não é permitido</h2>
        <ul>
            <li>Partilhar material protegido sem autorização de quem tem os direitos.</li>
            <li>Conteúdo ilegal, ofensivo ou discriminatório.</li>
            <li>Dados pessoais de outras pessoas, como pautas com nomes, documentos de identificação ou contactos.</li>
            <li>Ficheiros com vírus ou que prejudiquem o funcionamento do sistema.</li>
            <li>Indicar curso, cadeira ou ano falsos, ou tentar contornar os limites do sistema.</li>
        </ul>

        <h2>5. Denúncias e remoção</h2>
        <p>Qualquer utilizador pode denunciar um documento. Os administradores podem remover conteúdos, e suspender ou apagar contas, quando estes termos não forem cumpridos, sem aviso prévio. Quem tiver os direitos sobre um material pode pedir a sua remoção através do contacto indicado abaixo.</p>

        <h2>6. Limites de uso</h2>
        <p>Existem limites de espaço por utilizador, de tamanho de ficheiros e de envios por dia. Estes limites podem mudar.</p>

        <h2>7. Dados pessoais</h2>
        <p>Guardamos o teu nome, o teu email, a tua palavra-passe (cifrada), os documentos que partilhas e a data em que aceitaste estes termos. Usamos estes dados apenas para o funcionamento do Repositório. Não os vendemos, e só os partilhamos com os serviços técnicos necessários para o manter em funcionamento, como o alojamento. O teu nome aparece nos documentos que partilhas. Podes apagar a tua conta a qualquer momento no teu perfil, o que remove também os documentos que partilhaste.</p>

        <h2>8. Disponibilidade e responsabilidade</h2>
        <p>O Repositório é oferecido como está, sem garantia de que esteja sempre disponível. O material é partilhado pelos utilizadores e pode conter erros. Quem gere o Repositório não garante que o conteúdo esteja correcto ou completo.</p>

        <h2>9. Alterações</h2>
        <p>Estes termos podem ser alterados. Quando a mudança for importante, poderá ser pedido que os aceites outra vez.</p>

        <h2>10. Contacto</h2>
        <p>Para pedidos de remoção, dúvidas ou problemas, escreve para <a href="mailto:{{ $contacto }}" class="uj-link">{{ $contacto }}</a>.</p>
    </main>
</body>
</html>