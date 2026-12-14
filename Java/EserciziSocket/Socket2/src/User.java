public class User {
    protected String user;
    protected String password;
    protected int numero;

    public User(String user, String password, int numero) {
        this.user=user;
        this.password=password;
        this.numero=numero;
    }

    public String toString() {
        return "Utente = " +user+ " Password = " +password+ " Numero = " +numero;
    }
}
