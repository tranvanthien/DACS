
function send_res(frmContact) {
	txtName = frmContact.txtName.value;
	txtTel = frmContact.txtTel.value;
	txtEmail = frmContact.txtEmail.value;
	txtContent = frmContact.txtContent.value;
	txtSubject = frmContact.txtSubject.value;
	txtAddress = frmContact.txtAddress.value;

	if (!txtName) {
		jAlert("Vui lòng nhập họ tên !", 'Thông báo');
		frmContact.txtName.focus();
		return false;
	}
	if (!txtEmail) {
		jAlert("Vui lòng nhập email !", 'Thông báo');
		frmContact.txtEmail.focus();
		return false;
	}
	if (!txtTel) {
		jAlert("Vui lòng nhập số điện thoại !", 'Thông báo');
		frmContact.txtTel.focus();
		return false;
	}
	if (!txtAddress) {
		jAlert("Vui lòng nhập địa chỉ !", 'Thông báo');
		frmContact.txtAddress.focus();
		return false;
	}
	if (!txtSubject) {

		jAlert("Vui lòng nhập tiêu đề !", 'Thông báo');
		frmContact.txtSubject.focus();
		return false;
	}


	email = txtEmail
	if (!email.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
		jAlert('Địa chỉ email không hợp lệ.', 'Thông báo');
		frmContact.txtEmail.focus();
		return false;

	}
	else {

		$.ajax({
			url: BASE_URL + "lien-he/pagecontacttask-submit/",
			global: false,
			type: "POST",
			data: ({ name: txtName, email: txtEmail, tel: txtTel, address: txtAddress, subject: txtSubject, content: txtContent }),
			dataType: "html",
			async: false,
			success: function (msg) {
				msg = $.trim(msg);

				if (msg == 0) {
					jAlert('Vui lòng nhập đầy đủ thông tin liên hệ!', 'Thông báo');
				}
				else if (msg == 1) {
					jAlert('Có lỗi với việc gửi thông tin hệ, bạn vui lòng thử lại sau!', 'Thông báo');
				}
				else if (msg == 2) {

					jAlert('Thông tin liên hệ của bạn đã được gửi đi, chúng tôi sẽ liên hệ với bạn ngay khi có thể?', 'Thông báo');
					setTimeout(function (e) { location.href = BASE_URL; }, 3000);

				}
				else {
					jAlert('Có lỗi xảy ra!', 'Thông báo');
				}
			}
		});

		return false;

	}
}