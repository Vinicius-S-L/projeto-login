document.addEventListener("DOMContentLoaded", () => {
  const botaoPonto = document.getElementById("botaoPonto");
  const ultimoPonto = document.getElementById("ultimoPonto");
  const mensagem = document.getElementById("mensagem");
  const entradaHorario = document.getElementById("entrada-horario");
  const saidaHorario = document.getElementById("saida-horario");
  const botaoSair = document.getElementById("botaoSair"); // Novo botão de sair
  const listaHistorico = document.getElementById("lista-historico"); // Nova lista de histórico

  // Função para carregar os dados
  function carregarPontos() {
    const entrada = localStorage.getItem("pontoEntrada");
    const saida = localStorage.getItem("pontoSaida");
    const ultimo = localStorage.getItem("ultimoPonto");

    if (entrada) {
      entradaHorario.textContent = entrada;
    } else {
      entradaHorario.textContent = "--:--"; // Reseta o campo
    }
    if (saida) {
      saidaHorario.textContent = saida;
    } else {
      saidaHorario.textContent = "--:--"; // Reseta o campo
    }
    if (ultimo) {
      ultimoPonto.textContent = ultimo;
    } else {
      ultimoPonto.textContent = "";
    }
  }

  // Função para salvar os dados
  function salvarPonto(tipo) {
    const agora = new Date();
    const horarioFormatado = agora.toLocaleTimeString("pt-BR", {
      hour12: false,
    });

    if (tipo === "entrada") {
      localStorage.setItem("pontoEntrada", horarioFormatado);
      entradaHorario.textContent = horarioFormatado;
      mensagem.textContent = `Ponto de entrada batido com sucesso às ${horarioFormatado}!`;
    } else if (tipo === "saida") {
      localStorage.setItem("pontoSaida", horarioFormatado);
      saidaHorario.textContent = horarioFormatado;
      mensagem.textContent = `Ponto de saída batido com sucesso às ${horarioFormatado}!`;
    }

    localStorage.setItem("ultimoPonto", agora.toLocaleString("pt-BR"));
    ultimoPonto.textContent = agora.toLocaleString("pt-BR");
  }

  // Função para buscar e exibir o histórico
  async function carregarHistorico() {
    try {
      const response = await fetch("fetch_history.php");
      const historico = await response.json();

      // Limpa a lista antes de inserir novos itens
      listaHistorico.innerHTML = "";

      if (historico.length > 0) {
        historico.forEach((ponto) => {
          const li = document.createElement("li");
          li.textContent = `Data: ${ponto.data} | Entrada: ${ponto.entrada} | Saída: ${ponto.saida}`;
          listaHistorico.appendChild(li);
        });
      } else {
        const li = document.createElement("li");
        li.textContent = "Nenhum ponto registrado.";
        listaHistorico.appendChild(li);
      }
    } catch (error) {
      console.error("Erro ao carregar o histórico:", error);
      const li = document.createElement("li");
      li.textContent = "Erro ao carregar o histórico.";
      listaHistorico.appendChild(li);
    }
  }

  // Lógica para o botão de ponto
  botaoPonto.addEventListener("click", () => {
    const entradaSalva = localStorage.getItem("pontoEntrada");
    const saidaSalva = localStorage.getItem("pontoSaida");

    if (!entradaSalva) {
      salvarPonto("entrada");
    } else if (!saidaSalva) {
      salvarPonto("saida");
    } else {
      mensagem.textContent = "Você já bateu todos os pontos do dia.";
    }
  });

  // Lógica para o botão de sair
  botaoSair.addEventListener("click", async () => {
    const entradaSalva = localStorage.getItem("pontoEntrada");
    const saidaSalva = localStorage.getItem("pontoSaida");

    if (entradaSalva && saidaSalva) {
      try {
        const response = await fetch("save_data.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            entrada: entradaSalva,
            saida: saidaSalva,
          }),
        });

        if (response.ok) {
          const data = await response.json();
          if (data.success) {
            alert("Ponto salvo com sucesso!");
          } else {
            alert("Erro ao salvar o ponto.");
          }
        } else {
          alert(
            "Erro na comunicação com o servidor. Status: " + response.status,
          );
        }
      } catch (error) {
        console.error("Erro na requisição:", error);
        alert("Ocorreu um erro na requisição. Verifique o console.");
      }
    } else {
      alert("Não há dados de entrada e saída para salvar.");
    }

    // Limpa o localStorage e redireciona, independente do sucesso do salvamento
    localStorage.clear();
    window.location.href = "../login/index-login.html";
  });

  // Chama as funções para carregar os pontos e o histórico
  carregarPontos();
  carregarHistorico();
});
