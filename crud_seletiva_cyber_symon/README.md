CRUD Cyber Security - Seletiva Taubaté Worldskills
_____

Vulnerabilidades mitigadas:

SQL Injection: Vulnerabilidade mitigada por meio do uso de "PDO com Prepared Statements".
XSS: Vulnerabilidade mitigada via Sanitização de output com "htmlspecialchars()".
_____

Prevenção de erros: Uso de Javascript para impedir exclusão acidental de dados.

Feature de acordo com a indústria: Foram limitados a quantidade de caracteres permitidos para nome e email com 100 e 254 respectivamente de acordo com o padrão considerado correto e seguro.
_____

Como rodar:

1. Certifique-se de que o Apache e MySQL estão ativos no XAMPP.

2. Importe o arquivo sql/setup.sql no phpMyAdmin.

3. Acesse via localhost/crud_seletiva_cyber_symon/.