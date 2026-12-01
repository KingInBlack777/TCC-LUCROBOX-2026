# LUCROBOX + XAMPP + MySQL

## Instalação
1. Instale/inicie o XAMPP.
2. Ligue **Apache** e **MySQL** no painel do XAMPP.
3. Copie a pasta `LUCROBOX` para `C:\xampp\htdocs\`.
4. Abra `http://localhost/phpmyadmin`.
5. Vá em **Importar** e importe o arquivo `database.sql`.
6. Abra `http://localhost/LUCROBOX/`.

## Estrutura
- `index.html`: interface do LUCROBOX.
- `api.php`: API PHP que grava/lê/apaga os produtos no MySQL.
- `database.sql`: cria o banco `lucrobox` e a tabela `produtos`.
- `Lucrobox.css`: estilos.
- `LUCROBOX.png`: logo.

## O que mudou
Os produtos não ficam mais em `const produtos = []` no JavaScript. Ao cadastrar, o navegador envia os dados para `api.php`, que grava no MySQL. Ao abrir a tabela, os dados são carregados novamente do banco. O reset usa `TRUNCATE TABLE` através da API.

As funções de cálculo, gráfico, PDF e Excel continuam no navegador, mas usam os dados vindos do banco.

## Senha do MySQL
A configuração padrão do XAMPP costuma ser usuário `root` sem senha. Se o seu MySQL tiver senha, edite `$user` e `$pass` no início de `api.php`.

## Importante
Não abra o `index.html` diretamente pelo duplo clique. Use `http://localhost/LUCROBOX/`, pois o PHP precisa do Apache.
