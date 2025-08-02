import java.sql.*;
public class testConexion {
	public static void main(String[] args) {
		// TODO Auto-generated method stub
		Connection c=ConexionBD.getConexion();
		if (c!=null){
			System.out.println("Si conecto");
			}
		else{
			System.out.println("No conecto");
		}
		ConexionBD.desconectar();	
	}
}
