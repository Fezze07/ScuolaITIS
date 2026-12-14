public class Posto {
    private String targa;
    private String nome;
    private String cognome;
    private String tipo;
    private final int costo;
    public Posto() {
        targa = "";
        nome = "";
        cognome = "";
        tipo = "";
        costo = 0;
    }
    public Posto(String nome, String cognome, String targa, String tipo, int costo) {
        this.targa = targa;
        this.nome = nome;
        this.cognome = cognome;
        this.tipo = tipo;
        this.costo = costo;
    }

    public void setTarga(String targa) {
        this.targa = targa;
    }
    public String getTarga() {
        return targa;
    }
    public void setNome(String nome) {
        this.nome = nome;
    }
    public String getNome() {
        return nome;
    }
    public void setCognome(String cognome) {
        this.cognome = cognome;
    }
    public String getCognome() {
        return cognome;
    }
    public void setTipo(String tipo) {
        this.tipo = tipo;
    }
    public String getTipo() {
        return tipo;
    }
    public int getCosto() {
        return costo;
    }
}
