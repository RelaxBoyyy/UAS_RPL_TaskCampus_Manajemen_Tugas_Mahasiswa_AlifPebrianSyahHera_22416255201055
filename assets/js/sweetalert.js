// Konfirmasi Logout
function confirmLogout(url){

    Swal.fire({

        title:'Logout?',

        text:'Apakah Anda yakin ingin keluar?',

        icon:'question',

        showCancelButton:true,

        confirmButtonColor:'#2563EB',

        cancelButtonColor:'#EF4444',

        confirmButtonText:'Ya, Logout',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location=url;

        }

    });

}



// Konfirmasi Hapus

function confirmDelete(url){

    Swal.fire({

        title:'Hapus Tugas?',

        text:'Data yang dihapus tidak dapat dikembalikan.',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#2563EB',

        cancelButtonColor:'#EF4444',

        confirmButtonText:'Ya, Hapus',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location=url;

        }

    });

}