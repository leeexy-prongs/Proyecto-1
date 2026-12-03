// se listan los objetos HTML que se contralaran con con el DOM mediante JS 
let formListas =  document.querySelector("#form_listas")
let docentesOp = document.querySelector("#docentes_op")
let grupoOp = document.querySelector("#grupo_op")
let moduloOp = document.querySelector("#moduloOp")

//funcion ajax para buscar segun los filtros de las listas desplegables
formListas.addEventListener("submit", (e)=>{
    e.preventDefault()
    let thead_lista = document.querySelector("#lista_asistencia")
    thead_lista.innerHTML = ""
    $.get("php/scripts/index_lista.php",{"docente":docentesOp.value, "grupo":grupoOp.value, "modulo":moduloOp.value}, (data)=>{
        
        try {

            data.response.forEach(element =>{
                thead_lista.innerHTML += `
                <tr style="border:1px solid #000000; text-align: center;">
                    <td>${element.matricula}</td>
                    <td style="border-right: none;">${element.app}</td>
                    <td style="border-right: none; border-left: none;">${element.apm}</td>
                    <td style="border-left: none;">${element.nombre}</td>
                    <td><input type="checkbox" onchange="asistencia_obj(this,${element.matricula})"/></td>
                </tr>`
            })
        } catch (error) {
            alert(`Error al realizar la solicitud "${error.message}" por favor intente mas tarde`)
        }
        
        
    },"JSON").fail((error)=>{
        alert(`Error al realizar la solicitud: ${error.message}`)
    })
})

//esta funcion s emantiene atenta del cambio de la lista de grupo para cargara las materias segun los filtros de las listas
grupoOp.addEventListener("change", ()=>{
    $.get("php/scripts/index_modulos.php", {"docente":docentesOp.value, "grupo":grupoOp.value}, (data)=>{
        moduloOp.innerHTML = '<option value="%">Modulo</option>'
        data.response.forEach(element =>{
            moduloOp.innerHTML += `<option value="${element.id}">${element.modulo}</option>`
        })
    },"JSON").fail((error)=>{
        alert(`Error al realizar la solicitud: ${error.message}`)
    })
})

//esta funcion s emantiene atenta al cambio que se realice en la lista de docentes para cargar los grupos a los que ese docente imparte clases
docentesOp.addEventListener("change", ()=>{
    document.querySelector("#lista_asistencia").innerHTML = ""
    $.get("php/scripts/index_grupo.php", {"docente":docentesOp.value}, (data)=>{
        grupoOp.innerHTML = '<option value="%">Grupo</option>'
        data.response.forEach(element => {
            grupoOp.innerHTML += `<option value="${element.grupo}">${element.grupo}</option>`
        });
    },"JSON").fail((error)=>{
        alert(`Error al realizar la solicitud: ${error.message}`)
    })
})

//se ejecuta al iniciar la aplicacion para trare los nombres de todos los docentes desde la base de datos
const lectura_options = ()=>{
    // AJAX Get para obtener los datos del select de docentes 
    $.get("php/scripts/index_docentes.php", (data)=>{
        data.response.forEach(element => {
            docentesOp.innerHTML += `
                <option value="${element.matricula}">${element.nombre} ${element.app} ${element.apm}</option>`
        });
    },"JSON").fail((error)=>{
        alert(`Error al realizar la solicitud: ${error.message}`)
    })
}

const asistencia_obj = (checkbox, matricula)=>{
    
    let asistencia = checkbox.checked ? 1 : 0;

    let registro = { 
        "matricula": matricula, 
        "asistencia": asistencia, 
        "docente": docentesOp.value, 
        "grupo": grupoOp.value, 
        "modulo": moduloOp.value 
    };
    
    ajax_assitencia(registro)

}
lectura_options()

const ajax_assitencia = (asistencia)=>{
    let mesagePlace = document.querySelector("#alert_messaje")
    $.post("php/scripts/index_asistencia.php",asistencia, (data)=>{
        mesagePlace.innerHTML = `<div class="alert alert-info" role="alert">
            ${data.response}
        </div>`

        setTimeout(function(){
            mesagePlace.innerHTML = ""
        }, 500);
    },"JSON" )
    .fail((error)=>{
        alert(`Error al conectar con el servidor: ${error.message}`)
    })
}