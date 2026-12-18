        <div class="form-check text-start my-3">
          <form action='remember.php' method="post">
              <input class="form-check-input" type="checkbox" id="remember" name="remember"/>
              <label class="form-check-label laranja" for="remember">
                <span>Lembrar</span>
              </label>

            <button type="submit" id="entrar"><b>Entrar</b></button>
        </form>

<?
$remember = $_POST['remember'];

echo "remember =" . $remember;

?>