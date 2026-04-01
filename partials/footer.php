<footer class="footer" id="avalie">
        <div class="footer-container">
            <h2>Avalie nosso site</h2>

            <p>Nos conte como foi sua experiencia com a gente</p>

            <form class="form-avaliacao" action="processa-contato.php" method="get">

                <input type="text" placeholder="Seu nome" name="nome" required>

                <input type="email" placeholder="Seu email" name="email" required>

                <select required name="avaliacao" >
                    <option value="">Nota do site</option>
                    <option>⭐1 - Muito ruim</option>
                    <option>⭐⭐2 - Ruim</option>
                    <option>⭐⭐⭐3 - Médio</option>
                    <option>⭐⭐⭐⭐4 - Bom</option>
                    <option>⭐⭐⭐⭐⭐5 - Excelente</option>
                </select>

                <textarea placeholder="Deixe seu comentario" name="mensagem" rows="4"></textarea>

                <button type="submit">Enviar Avaliação</button>
            </form>
            
            <p class="copy">© 2026 Hector Pizzaria</p>
        </div>
        
    </footer>