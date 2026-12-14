public class Alunno {
    private String nome;
    private String cognome;
    private double voto;
    private boolean presente;
    public Alunno(String nome,String cognome) {
        this.nome=nome;
        this.cognome=cognome;
        this.voto=0.0;
        this.presente=false;
    }

    public void setVoto(double voto) {
        this.voto=voto;
    }
    public double getVoto() {
        return voto;
    }
    public void setPresente(boolean presente) {
        this.presente=presente;
    }
    public boolean getPresente() {
        return presente;
    }
    public void stampaAlunno() {
        System.out.print(nome +" "+cognome);
    }
}
