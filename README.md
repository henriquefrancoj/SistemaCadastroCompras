# Sistema de Cadastro de Compras

Projeto desenvolvido para a disciplina de Desenvolvimento de Sistemas da ETEC.

## Sobre o projeto

Formulário web desenvolvido em HTML e PHP para cadastro de compras.

O sistema permite informar:

- Nome do cliente;
- Valor da compra;
- Forma de pagamento.

Após o envio do formulário utilizando o método POST, o PHP processa a forma de pagamento e calcula o desconto correspondente.

## Formas de pagamento

| Forma de pagamento | Desconto |
|---|---:|
| Cartão de crédito | 0% |
| Boleto | 8% |
| Depósito | 10% |

## Tecnologias utilizadas

- HTML5
- CSS3
- PHP

## Estrutura do projeto

```text
/
├── cadastro.html
├── processaCompra.php
└── style.css
```
## Desenvolvido para

Disciplina de Desenvolvimento de Sistemas — ETEC.