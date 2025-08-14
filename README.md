
Sistema de Gestão - Instruções de Instalação e Uso
Este repositório contém um sistema em PHP que utiliza MySQL como banco de dados. Para rodar localmente, utilizaremos o USBWebserver.

Download e instalação do USBWebserver

Baixe o USBWebserver no link oficial: https://www.usbwebserver.net/downloads/USBWebserver%20v8.6.zip

Extraia o conteúdo do arquivo .zip em uma pasta no seu computador, por exemplo: C:\USBWebserver.

Abra a pasta e execute o arquivo USBWebserver.exe.

Colocando o sistema na pasta correta

Na pasta do USBWebserver, entre em root/.

Apague qualquer arquivo que estiver lá.

Copie todos os arquivos do seu projeto para dentro da pasta root.

Configuração do banco de dados

Abra o USBWebserver e clique em PHPMyAdmin.

Crie um novo banco de dados:

Nome sugerido: telecontrol

Tipo de collation: utf8_general_ci

Clique no banco criado e vá em Importar.

Selecione o arquivo .sql que está na pasta do projeto (localhost.sql) e clique em Executar.

Iniciando e acessando o sistema

Certifique-se de que o USBWebserver esteja rodando e que os indicadores de Apache e MySQL estejam verdes.

Abra seu navegador e acesse: http://localhost

Caso o projeto esteja em uma subpasta dentro de root, acesse: http://localhost/nome_da_pasta

A tela de login do sistema será exibida.

Use o usuário e senha padrão:

Usuário: joao

Senha: 123

Pronto! O sistema está funcionando localmente e você já pode utilizá-lo normalmente.
