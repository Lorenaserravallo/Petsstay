import mysql.connector
from PyQt5 import uic,QtWidgets
from PyQt5.QtWidgets import QMessageBox



def connect():

    #string de conexão usbwebserver mysql
    conn = mysql.connector.connect (
    user = 'root',
    password = '',
    host = 'localhost',
    port = '3306',
    database = 'tccofc'
    )

    return conn

def tela1():
    formulario1.close()
    formulario.show()


def tela2():
    formulario.close()
    formulario1.show()

def tela3():
    formulario1.close()
    formulario3.show()

def tela4():
     formulario3.close()
     formulario4.show()

def gravar():
    try:
  
        nome=str(formulario.txt_nome.text())
        email=str(formulario.txt_email.text())
        telefone=str(formulario.txt_telefone.text())
        senha=str(formulario.txt_senha.text())
        #rsenha=str(formulario.txt_rsenha.text())
        rsenha = senha
    
        if senha != rsenha:
            mensagem = QMessageBox()
            mensagem.setIcon(QMessageBox.Warning)
            mensagem.setText('Senhas não conferem!')
            mensagem.setWindowTitle('CADASTRO DE CONTAS')
            mensagem.setIcon(QMessageBox.Icon.Warning)
            mensagem.setStandardButtons(QMessageBox.Ok)
            mensagem.exec()
        else:
            conn = connect()
            cursor = conn.cursor()
            SQL = f"SELECT * FROM tb_prestadores WHERE email=%s"
            cursor.execute(SQL, (email,))
            resultado = cursor.fetchall()
       
            if len(resultado) > 0:
                messagem = QMessageBox()
                messagem.setIcon(QMessageBox.Icon.Information)
                messagem.setText(str('Cadastro já existente!'))
                messagem.setStandardButtons(QMessageBox.Ok)
                messagem.exec_()
            else:
                SQL = f"Insert into tb_prestadores (nome,email,telefone,senha) values (%s, %s, %s, %s)"
                cursor.execute(SQL, (nome, email, telefone, senha))
                conn.commit()
                mensagem = QMessageBox()
                mensagem.setIcon(QMessageBox.Information)
                mensagem.setText("Dados Enviados com Sucesso!")
                mensagem.setWindowTitle("CADASTRO DE CONTAS")
                mensagem.setStandardButtons(QMessageBox.Ok)
                mensagem.exec()
                formulario.txt_nome.clear()
                formulario.txt_email.clear()
                formulario.txt_telefone.clear()
                formulario.txt_senha.clear()
                #formulario.txt_rsenha.clear()
                formulario.txt_nome.setFocus()

                #redireciona login
                tela2()
                
    except Exception as e:
                message_box = QMessageBox()
                message_box.setIcon(QMessageBox.Critical)
                message_box.setText(f'Erro ao gravar: {str(e)}')
                message_box.setStandardButtons(QMessageBox.Ok)
                message_box.exec_()


    #Front-End Qtdesigner
    
app=QtWidgets.QApplication([])

formulario=uic.loadUi("./desing-cadastro_prestador.ui")
formulario1=uic.loadUi("./Login_python.ui")
formulario3=uic.loadUi("./aba_inicial.ui")
formulario4=uic.loadUi("./main.ui")


#formulario.btn_cadastrarar.clicked.connect
formulario1.btn_logar.clicked.connect(tela3)
formulario.btn_login.clicked.connect(tela2)
formulario1.btn_cadastro.clicked.connect(tela1)
formulario.btn_cadastrarar.clicked.connect(gravar)
formulario3.btn_calendario.clicked.connect(tela4)
formulario4.btn_duvidas.clicked.connect(tela3)
formulario.show()
app.exec()
