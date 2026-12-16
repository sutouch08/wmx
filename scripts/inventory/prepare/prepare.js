//---- ไปหน้าจัดสินค้า
function goPrepare(code) {
  $('#order-code').val('');
  let url = `${HOME}process/${code}`;
  window.open(url, '_blank');
}

function goProcess(){
  window.location.href = `${HOME}view_process`;
}

function goToProcess() {
  let code = $('#order-code').val().trim();

  if(code.length) {
    goPrepare(code);
  }
}

function expressOrder() {
  window.location.href = `${HOME}express_order`;
}


$('#order-code').keyup(function(e) {
  if(e.keyCode === 13) {
    goToProcess();
  }
})


function pullBack(code) {
  $.ajax({
    url:`${HOME}pull_order_back`,
    type:'POST',
    cache:'false',
    data:{
      'order_code' : code
    },
    success:function(rs) {
      var rs = $.trim(rs);
      if(rs == 'success') {
        $(`#row-${code}`).remove();
        reIndex();
      }
      else {
        showError(rs);
      }
    },
    error:function(rs) {
      showError(rs);
    }
  });
}

//--- ไปหน้ารายการที่กำลังจัดสินค้าอยู่
function viewProcess(){
  window.location.href = `${HOME}view_process`;
}


function viewOrderDetail(code) {
  let url = `${BASE_URL}orders/orders/edit_order/${code}`;
  let width = 1000;
  let height = 800;
  let left = (screen.width - width) / 2;
  let top = (screen.height - height) / 2;
  window.open(url, '_blank', `width=${width},height=${height},top=${top},left=${left}`);
}