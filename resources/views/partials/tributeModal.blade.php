<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">श्रद्धांजलि अर्पित करें</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="बंद करें"></button>
            </div>

            <div class="modal-body">

                <form id="tributeForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">पूरा नाम</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="अपना पूरा नाम दर्ज करें"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">मोबाइल नंबर</label>
                        <input type="text"
                               name="mobile"
                               class="form-control"
                               placeholder="मोबाइल नंबर दर्ज करें"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">स्थान</label>
                        <input type="text"
                               name="location"
                               class="form-control"
                               placeholder="जिला / शहर का नाम दर्ज करें"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">श्रद्धांजलि संदेश</label>
                        <textarea name="message"
                                  class="form-control"
                                  rows="4"
                                  placeholder="अपना श्रद्धांजलि संदेश लिखें"></textarea>
                    </div>

                    <div class="form-btn-cnt">
                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            रद्द करें
                        </button>

                        <button type="submit" onclick="playAnimation()"
                                id="submitBtn"
                                class="btn btn-primary">
                            श्रद्धांजलि अर्पित करें
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>