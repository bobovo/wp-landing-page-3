# 🦷 Landing Page Institucional - OdontoCare Consultório Odontológico

### 🚀 Projeto de Portfólio Técnico - Desenvolvimento Web Moderno
**Desenvolvedor:** Jardel  

---

## 📋 Sobre o Projeto
Este projeto consiste em uma **Landing Page Institucional** de alta conversão voltada para o setor de saúde e odontologia (OdontoCare). O objetivo central foi o desenvolvimento de uma interface que transmita credibilidade, utilizando técnicas modernas de design de interface (UI), tipografia limpa e total adaptabilidade a dispositivos móveis (responsividade).

A aplicação foi estruturada de forma modular utilizando **Docker**, permitindo o isolamento completo de todas as dependências do servidor. A interface foi otimizada diretamente a nível de código para garantir o carregamento instantâneo das seções e imagens.

---

## 📸 Interface do Projeto
![Demonstração da Landing Page](README_SCREENSHOT.png)  

---

## 🛠️ Stack Tecnológico e Infraestrutura

* **Ambiente de Desenvolvimento:** WSL2 (Ubuntu Linux)
* **Containers / Orquestração:** **Docker & Docker Compose** para gerenciamento isolado do ambiente.
* **Banco de Dados Relacional:** **MySQL 8.0** integrado nativamente via persistência de volumes estáveis.
* **Frontend/Backend:** Estrutura ágil montada no arquivo `index.php`, com foco na entrega de código enxuto e sem o overhead comum de construtores visuais genéricos.

---

## 🚀 Diferenciais Técnicos Otimizados

1. **Estética Avançada e UI/UX:** Uso de gradiente profundo em tons de azul com padrões sutis de fundo, gerando alto contraste de leitura e uma experiência visual premium para o usuário.
2. **Arquitetura de Captação:** Cards informativos de serviços com ícones vetorizados organizados em grid, além de um formulário estruturado no rodapé para captação de potenciais agendamentos.
3. **Padrões de Versionamento (Git):** Configuração correta de regras do `.gitignore` para mascarar arquivos pesados do MySQL local (`db_data/`), assegurando um repositório leve, organizado e focado exclusivamente em código estrutural.

---

## ⚙️ Como Executar o Projeto Localmente

1. Clone o repositório em seu ambiente Linux/WSL2:
   ```bash
   git clone [https://github.com/bobovo/wp-landing-page-3.git](https://github.com/bobovo/wp-landing-page-3.git)
   cd wp-landing-page-3
2. Suba a infraestrutura do container Docker:
   ```bash
   docker-compose up -d
3. Acesse no seu navegador de preferência: http://localhost:8003
