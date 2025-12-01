CREATE TABLE `tarefas` (
  `id` int(11) NOT NULL,
  `descricao` varchar(300) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `concluido` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tarefas`
--

INSERT INTO `tarefas` (`id`, `descricao`, `criado_em`, `concluido`) VALUES
(2, 'estudar', '2025-12-01 01:03:38', 0);

--
-- Índices para tabelas despejadas

-- Índices de tabela `tarefas`
--
ALTER TABLE `tarefas`
  ADD PRIMARY KEY (`id`);


-- AUTO_INCREMENT para tabelas despejadas

-- AUTO_INCREMENT de tabela `tarefas`

ALTER TABLE `tarefas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;




