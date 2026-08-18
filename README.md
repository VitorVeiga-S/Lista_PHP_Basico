#  Exercícios Práticos em PHP - Lista 01

Repositório dedicado aos exercícios de fixação sobre conceitos básicos de PHP, desenvolvidos na disciplina de **Programação Back-end** do curso **Técnico em Desenvolvimento de Sistemas** (SENAI "A. Jacob Lafer").

---

##  Resumo dos Exercícios

### 1. Cálculo de Desconto em Compra (`1_preco.php`)
- **Objetivo:** Recebe o preço e a quantidade de um produto via formulário HTML (`POST`).
- **Lógica:** Multiplica o preço pela quantidade. Se o valor total for igual ou superior a **R$ 200,00**, aplica **10% de desconto** e exibe o valor final.

### 2. Validação de Aprovação Escolar (`2_aprovacao.php`)
- **Objetivo:** Verifica se um aluno foi aprovado com base na sua média e faltas.
- **Lógica:** Utiliza o operador lógico `&&` para garantir que a aprovação ocorra apenas se a **média for ≥ 6.0** e as **faltas forem ≤ 15**.

### 3. Gerador de Tabuada (`3_tabuada.php`)
- **Objetivo:** Imprime a tabuada de 1 a 10 para um determinado número.
- **Lógica:** Utiliza o laço `for` para realizar as multiplicações sequenciais e exibir a estrutura clássica da tabuada.

### 4. Análise de Notas da Turma (`4_notas.php`)
- **Objetivo:** Processa as notas de um vetor contendo 5 alunos.
- **Lógica:** Percorre o array com `foreach`, calcula a média da turma e identifica a maior e a menor nota do grupo.

### 5. Calculadora de IMC com Função (`5_imc.php`)
- **Objetivo:** Calcula o IMC e retorna a faixa de classificação de saúde.
- **Lógica:** Define a função `calcularIMC($peso, $altura)` e categoriza o resultado em *Abaixo do peso*, *Peso normal*, *Sobrepeso* ou *Obesidade* através de condicionais.
