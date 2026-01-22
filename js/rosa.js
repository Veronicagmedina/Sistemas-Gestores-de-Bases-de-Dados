//rosa 
//isto e só para "inserir" gestao-subitens e 
//""atualizar" edicao-dados
// Client-side dos campos obrigatorios
document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        const estadoInput = form.querySelector('input[name="estado"]');
        if (!estadoInput) return;
        const estado = estadoInput.value;
        // apenas validar inserção e atualização DE SUBITENS (n de valores)
        if (estado !== "inserir" && estado !== "atualizar") return;
        //verificar se é o formulário de gestão de subitens (tem o campo nome_subitem)
        const nomeSubitem = form.querySelector('input[name="nome_subitem"]');
        if (!nomeSubitem) return; // Se n tem esse campo, n é formulário certo
        form.addEventListener("submit", function (e) {
            const erros = [];
            const tipoValor = form.querySelector('input[name="tipo_valor"]:checked');
            const itemId = form.querySelector('select[name="item_id"]');
            const tipoCampo = form.querySelector('input[name="tipo_campo"]:checked');
            const ordem = form.querySelector('input[name="ordem"]');
            const tamanhoCampo = form.querySelector('input[name="tamanho_campo"]');
            const unitId = form.querySelector('select[name="unit_id"]');
            const obrigatorio = form.querySelector('input[name="obrigatorio"]:checked');
            // nomeSubitem
            if (!nomeSubitem || nomeSubitem.value.trim() === "") {
                erros.push("O nome do subitem é obrigatório.");
            }
            // tipoValor
            if (!tipoValor) {
                erros.push("O tipo de valor é obrigatório.");
            }
            // itemId
            if (!itemId || itemId.value === "") {
                erros.push("O item é obrigatório.");
            }
            // tipoCampo
            if (!tipoCampo) {
                erros.push("O tipo do campo no formulário é obrigatório.");
            }
            // Ordem
            if (!ordem || ordem.value === "" || isNaN(ordem.value) || Number(ordem.value) <= 0) {
                erros.push("A ordem do campo no formulário deve ser um número superior a 0.");
            }
            //sim/nao obrigatorio
            if (!obrigatorio) {
                erros.push("O campo obrigatório deve ser selecionado.");
            }
            //tipoCampo só pode ser
            if (tipoCampo) {
                const tipoCampoValor = tipoCampo.value;
                if (tipoCampoValor === "text" || tipoCampoValor === "textbox") {
                    if (!tamanhoCampo || tamanhoCampo.value.trim() === "") {
                        erros.push("O tamanho do campo no formulário é obrigatório para campos do tipo text ou textbox.");
                    }
                }
                if (tipoCampoValor === "textbox" && tamanhoCampo && tamanhoCampo.value.trim() !== "") {
                    const regexTextbox = /^\d+x\d+$/;
                    if (!regexTextbox.test(tamanhoCampo.value.trim())) {
                        erros.push("O tamanho do campo text box deve ter o formato NxM (ex: 40x5).");
                    }
                }
            }
            // unitId
            if (unitId && unitId.value !== "" && isNaN(unitId.value)) {
                erros.push("O tipo de unidade selecionado é inválido.");
            }
            if (erros.length > 0) {
                e.preventDefault();
                alert(
                    "Foram encontrados os seguintes erros:\n\n" +
                    erros.map(e => "- " + e).join("\n")
                    //erros[]
                );
            }
        });
    });
});
// inputs sem requireds e UX >>>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("form").forEach(form => {
        const estado = form.querySelector('input[name="estado"]');
        if (!estado || estado.value !== "validar") return;
        form.addEventListener("submit", function (e) {
            const erros = [];
            //inputs, textareas e selects do forms
            const campos = form.querySelectorAll("input, textarea, select");
            const processados = new Set();
            campos.forEach(campo => {
                const name = campo.name;
                if (!name || processados.has(name)) return;
                processados.add(name);
                const inputsMesmoNome = form.querySelectorAll(`[name="{$name}"]`);
                let valor = null;
                //radio
                if (inputsMesmoNome[0].type === "radio") {
                    const checked = form.querySelector(`[name="{$name}"]:checked`);
                    valor = checked ? checked.value : null;
                }
                // checkbox
                else if (inputsMesmoNome[0].type === "checkbox") {
                    const checked = [...inputsMesmoNome].filter(i => i.checked);
                    valor = checked.map(i => i.value);
                }
                // textarea / input / select
                else {
                    valor = campo.value.trim();
                }
                // campo vazio, PHP decide se é obrigatório
                if (
                    valor === null ||
                    valor === "" ||
                    (Array.isArray(valor) && valor.length === 0)
                ) {
                    return;
                }
                const type = campo.type;
                //int
                if (type === "text" && campo.closest("label")?.textContent.match(/int/i)) {
                    if (!Number.isInteger(Number(valor))) {
                        erros.push(`O campo "{$name}" tem de ser um número inteiro.`);
                    }
                }
                // double
                if (type === "text" && campo.closest("label")?.textContent.match(/double/i)) {
                    const normalizado = valor.replace(",", ".");
                    if (isNaN(normalizado)) {
                        erros.push(`O campo "{$name}" tem de ser um número decimal.`);
                    }
                }
            });
            if (erros.length > 0) {
                e.preventDefault();
                alert(
                    "Foram encontrados os seguintes erros:\n\n" +
                    erros.map(e => "- " + e).join("\n")
                );
            }
        });
    });
});
//data, nome, data e nome
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("form").forEach(form => {
        const estado = form.querySelector('input[name="estado"]');
        if (!estado || estado.value !== "escolher_crianca") return;
        form.addEventListener("submit", function (e) {
            const nome = form.querySelector('input[name="nome"]')?.value.trim();
            const data = form.querySelector('input[name="data"]')?.value.trim();
            if (nome === "" && data === "") {
                e.preventDefault();
                alert("Deve introduzir pelo menos o nome ou a data de nascimento da criança.");
            }
        });
    });
});
// botão fundo
// 1 clique  - scroll down aos poucos
// 2 cliques- scroll até ao fundo
document.addEventListener("DOMContentLoaded", function () {
    const btn = document.createElement("button");
    btn.id = "scrollDownBtn";
    btn.innerText = "↓";
    document.body.appendChild(btn);
    let clickCount = 0;
    let clickTimer;
    window.addEventListener("scroll", () => {
        const nearBottom =
            window.innerHeight + window.scrollY >= document.body.offsetHeight - 200;
        btn.style.display = nearBottom ? "none" : "block";
    });
    btn.addEventListener("click", () => {
        clickCount++;
        if (clickCount === 1) {
            clickTimer = setTimeout(() => {
                clickCount = 0;
            }, 300);
            window.scrollBy({
                top: 300,
                behavior: "smooth"
            });
        } else if (clickCount === 2) {
            clearTimeout(clickTimer);
            window.scrollTo({
                top: document.body.scrollHeight,
                behavior: "smooth"
            });
            clickCount = 0;
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    if (window.location.pathname.includes("edicao-de-dados")) {
        return;
    }
    const table = document.querySelector("table");
    if (!table) return;
    const filterContainer = document.createElement("div");
    filterContainer.style.margin = "10px 0";
    filterContainer.style.display = "flex";
    filterContainer.style.alignItems = "center";
    const filterIcon = document.createElement("span");
    filterIcon.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24" style="margin-right:6px; color:#1D3557;">
            <path d="M10 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16zm13.707 20.293-6.387-6.386a10 10 0 1 0-1.414 1.414l6.387 6.387a1 1 0 0 0 1.414-1.414zM10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>
        </svg>
    `;
    const filterInput = document.createElement("input");
    filterInput.type = "text";
    filterInput.placeholder = "Filtrar tabela...";
    filterInput.style.padding = "8px";
    filterInput.style.borderRadius = "6px";
    filterInput.style.border = "1px solid #ccc";
    filterInput.style.minWidth = "200px";
    filterContainer.appendChild(filterIcon);
    filterContainer.appendChild(filterInput);
    table.parentNode.insertBefore(filterContainer, table);
    filterInput.addEventListener("input", function () {
        const filterValue = this.value.toLowerCase();
        const rows = table.querySelectorAll("tbody tr, tr");
        rows.forEach((row, index) => {
            if (index === 0) return; // ignorar cabeçalho
            const rowText = Array.from(row.cells).map(cell => cell.textContent.toLowerCase()).join(" ");
            row.style.display = rowText.includes(filterValue) ? "" : "none";
        });
    });
});