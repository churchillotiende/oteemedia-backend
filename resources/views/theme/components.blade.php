<x-layouts.app>
    <x-layouts.page-demo>

        <x-slot:sidenav>
            <x-nav.side.wrapper>
                <x-nav.side.demo-content />
            </x-nav.side.wrapper>
        </x-slot>

        <x-layouts.page-header title="Components">
            <x-slot:breadcrumbs>
                <x-nav.crumbs.link title="Home" href="#" />
                <x-nav.crumbs.active title="Components" />
            </x-slot>
            <x-slot:actions>
                <x-action.back-link href="#" />
                <x-action.create-link href="#" />
            </x-slot>
        </x-layouts.page-header>

        <x-layouts.comp-section title="Alerts" id="comp_alerts">
            <x-alerts.primary title="Primary" text="Primary Alert" />
            <x-alerts.secondary title="Secondary" text="Secondary Alert" />
            <x-alerts.warning title="Warning" text="Warning Alert" />
            <x-alerts.danger title="Danger" text="Danger Alert" />
            <x-alerts.success title="Success" text="Success Alert" />
            <x-alerts.info title="Info" text="Info Alert" />
            <x-alerts.light title="Light" text="Light Alert" />
            <x-alerts.dark title="Dark" text="Dark Alert" />
        </x-layouts.comp-section>

        <x-layouts.comp-section title="Breadcrumbs" id="comp_breadcrumbs">
            <x-nav.crumbs.wrapper>
                <x-nav.crumbs.active title="Home" />
            </x-nav.crumbs.wrapper>

            <x-nav.crumbs.wrapper>
                <x-nav.crumbs.link title="Home" href="#" />
                <x-nav.crumbs.active title="Products" />
            </x-nav.crumbs.wrapper>

            <x-nav.crumbs.wrapper>
                <x-nav.crumbs.link title="Home" href="#" />
                <x-nav.crumbs.link title="Products" href="#" />
                <x-nav.crumbs.active title="Accessories" />
            </x-nav.crumbs.wrapper>
        </x-layouts.comp-section>

        <x-layouts.comp-section title="Buttons" id="comp_buttons">
            <x-layouts.card-title title="Default Buttons" />
            <x-action.button text="Primary" />
            <x-action.button text="Secondary" color="secondary" />
            <x-action.button text="Success" color="success" />
            <x-action.button text="Danger" color="danger" />
            <x-action.button text="Warning" color="warning" />
            <x-action.button text="Info" color="info" />
            <x-action.button text="Dark" color="dark" />
            <x-action.button text="Light" color="light" />
            <x-action.button text="Link" color="link" />
            <hr>

            <x-layouts.card-title title="Outline Buttons" />
            <x-action.button outline="1" text="Primary" />
            <x-action.button outline="1" text="Secondary" color="secondary" />
            <x-action.button outline="1" text="Success" color="success" />
            <x-action.button outline="1" text="Danger" color="danger" />
            <x-action.button outline="1" text="Warning" color="warning" />
            <x-action.button outline="1" text="Info" color="info" />
            <x-action.button outline="1" text="Dark" color="dark" />
            <x-action.button outline="1" text="Light" color="light" />
            <x-action.button outline="1" text="Link" color="link" />
            <hr>

            <x-layouts.card-title title="Button Sizes" />
            <p>
                <x-action.button text="Primary" size="lg" />
                <x-action.button text="Secondary" color="secondary" size="lg" />
                <x-action.button text="Success" color="success" size="lg" />
                <x-action.button text="Danger" color="danger" size="lg" />
                <x-action.button text="Warning" color="warning" size="lg" />
                <x-action.button text="Info" color="info" size="lg" />
                <x-action.button text="Dark" color="dark" size="lg" />
                <x-action.button text="Light" color="light" size="lg" />
                <x-action.button text="Link" color="link" size="lg" />
            </p>
            <p>
                <x-action.button text="Primary" />
                <x-action.button text="Secondary" color="secondary" />
                <x-action.button text="Success" color="success" />
                <x-action.button text="Danger" color="danger" />
                <x-action.button text="Warning" color="warning" />
                <x-action.button text="Info" color="info" />
                <x-action.button text="Dark" color="dark" />
                <x-action.button text="Light" color="light" />
                <x-action.button text="Link" color="link" />
            </p>
            <p>
                <x-action.button text="Primary" size="sm" />
                <x-action.button text="Secondary" color="secondary" size="sm" />
                <x-action.button text="Success" color="success" size="sm" />
                <x-action.button text="Danger" color="danger" size="sm" />
                <x-action.button text="Warning" color="warning" size="sm" />
                <x-action.button text="Info" color="info" size="sm" />
                <x-action.button text="Dark" color="dark" size="sm" />
                <x-action.button text="Light" color="light" size="sm" />
                <x-action.button text="Link" color="link" size="sm" />
            </p>
            <hr>
            <x-layouts.card-title title="Button Groups" />
            <br>
            <x-action.button-group size="lg">
                <x-action.button text="Left" />
                <x-action.button text="Middle" />
                <x-action.button text="Right" />
            </x-action.button-group>
            <br>
            <x-action.button-group>
                <x-action.button text="Left" />
                <x-action.button text="Middle" />
                <x-action.button text="Right" />
            </x-action.button-group>
            <br>
            <x-action.button-group size="sm">
                <x-action.button text="Left" />
                <x-action.button text="Middle" />
                <x-action.button text="Right" />
            </x-action.button-group>
        </x-layouts.comp-section>

        <x-layouts.comp-section title="Tables" id="comp_data_tables">
            <x-data.table>
                <x-slot:thead>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Estimate Date</th>
                    <th>Expiry Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </x-slot>
                <x-slot:tbody>
                    <tr>
                        <td><a href="estimate-view.html">EST-0001</a></td>
                        <td>Global Technologies</td>
                        <td>11 Mar 2019</td>
                        <td>17 Mar 2019</td>
                        <td>$2099</td>
                        <td>
                            <span class="badge bg-inverse-success">Accepted</span>
                        </td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="#" />
                            <x-data.td-action-link icon="fa-solid fa-trash-can" title="Delete" href="#" />
                        </x-data.td-action-dropdown>
                    </tr>
                    <tr>
                        <td><a href="estimate-view.html">EST-0002</a></td>
                        <td>Delta Infotech</td>
                        <td>11 Mar 2019</td>
                        <td>17 Mar 2019</td>
                        <td>$2099</td>
                        <td>
                            <span class="badge bg-inverse-danger">Declined</span>
                        </td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="#" />
                            <x-data.td-action-link icon="fa-solid fa-trash-can" title="Delete" href="#" />
                        </x-data.td-action-dropdown>
                    </tr>
                    <tr>
                        <td><a href="estimate-view.html">EST-0003</a></td>
                        <td>Cream Inc</td>
                        <td>11 Mar 2019</td>
                        <td>17 Mar 2019</td>
                        <td>$2099</td>
                        <td><span class="badge bg-inverse-info">Sent</span></td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="#" />
                            <x-data.td-action-link icon="fa-solid fa-trash-can" title="Delete" href="#" />
                        </x-data.td-action-dropdown>
                    </tr>
                    <tr>
                        <td><a href="estimate-view.html">EST-0004</a></td>
                        <td>International Software Inc</td>
                        <td>11 Mar 2019</td>
                        <td>17 Mar 2019</td>
                        <td>$2099</td>
                        <td>
                            <span class="badge bg-inverse-warning">Expired</span>
                        </td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="#" />
                            <x-data.td-action-link icon="fa-solid fa-trash-can" title="Delete" href="#" />
                        </x-data.td-action-dropdown>
                    </tr>
                </x-slot>
            </x-data.table>
        </x-layouts.comp-section>

        <x-layouts.comp-section title="Form" id="comp_form">
            <form class="row g-2">
                <div class="col-md-6">
                    <x-form.input label="First Name" placeholder="First Name" error_override="This field is required" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Last Name" placeholder="Last Name" />
                </div>
                <div class="col-md-6">
                    <x-form.input type="number" label="Age" placeholder="Age" />
                </div>
                <div class="col-md-6">
                    <x-form.select label="Priority" value="">
                        <option value="" disabled selected>Select Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </x-form.select>
                </div>

                <div class="col-12">
                    <x-form.textarea label="Description" placeholder="Your tale goes here" />
                </div>

                <div class="col-12">
                    <x-form.input type="file" label="Selfie" />
                </div>
            </form>

        </x-layouts.comp-section>

        <x-layouts.comp-section title="Cards" id="comp_cards">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links" imgSrc="{{ url('assets/img/img-01.jpg') }}">
                        <x-card.text>
                            Some quick example text to build on the card title and make
                            up the bulk of the card's content.
                        </x-card.text>
                        <x-card.link href="#" title="Card link" />
                        <x-card.link href="#" title="Another link" />
                    </x-card.base>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links" imgSrc="{{ url('assets/img/img-01.jpg') }}">
                        <x-card.text>
                            Some quick example text to build on the card title and make
                            up the bulk of the card's content.
                        </x-card.text>
                        <x-action.button text="Action Button" />
                    </x-card.base>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links" imgSrc="{{ url('assets/img/img-01.jpg') }}">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Cras justo odio</li>
                            <li class="list-group-item">Dapibus ac facilisis in</li>
                            <li class="list-group-item">Vestibulum at eros</li>
                        </ul>
                    </x-card.base>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links">
                        <x-card.text>
                            Some quick example text to build on the card title and make
                            up the bulk of the card's content.
                        </x-card.text>
                        <x-card.link href="#" title="Card link" />
                        <x-card.link href="#" title="Another link" />
                    </x-card.base>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links">
                        <x-card.text>
                            Some quick example text to build on the card title and make
                            up the bulk of the card's content.
                        </x-card.text>
                        <x-action.button text="Action Button" />
                    </x-card.base>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Cras justo odio</li>
                            <li class="list-group-item">Dapibus ac facilisis in</li>
                            <li class="list-group-item">Vestibulum at eros</li>
                        </ul>
                    </x-card.base>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <x-card.base header="Card with image and links">
                        <x-card.text>
                            Some quick example text to build on the card title and make
                            up the bulk of the card's content.
                        </x-card.text>
                        <x-action.button text="Action Button" />
                        <x-slot:footer>
                            This is my footer
                        </x-slot>
                    </x-card.base>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            <ul role="tablist" class="nav nav-tabs card-header-tabs float-end">
                                <li class="nav-item">
                                    <a href="#tab-1" data-bs-toggle="tab" class="nav-link active">Active</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab-2" data-bs-toggle="tab" class="nav-link">Link</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab-3" data-bs-toggle="tab" class="nav-link disabled">Disabled</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content pt-0">
                                <div role="tabpanel" id="tab-1" class="tab-pane fade show active">
                                    <h5 class="card-title">Card with tabs</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                                <div role="tabpanel" id="tab-2" class="tab-pane fade text-center">
                                    <h5 class="card-title">Card with tabs</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                                <div role="tabpanel" id="tab-3" class="tab-pane fade">
                                    <h5 class="card-title">Card with tabs</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            <ul role="tablist" class="nav nav-pills card-header-pills float-end">
                                <li class="nav-item">
                                    <a href="#tab-4" data-bs-toggle="tab" class="nav-link active">Active</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab-5" data-bs-toggle="tab" class="nav-link">Link</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab-6" data-bs-toggle="tab" class="nav-link disabled">Disabled</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div role="tabpanel" id="tab-4" class="tab-pane fade show active">
                                    <h5 class="card-title">Card with pills</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                                <div role="tabpanel" id="tab-5" class="tab-pane fade text-center">
                                    <h5 class="card-title">Card with pills</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                                <div role="tabpanel" id="tab-6" class="tab-pane fade">
                                    <h5 class="card-title">Card with pills</h5>
                                    <p class="card-text">Some quick example text to build on the card title
                                        and make up the bulk of the card's content.</p>
                                    <a class="btn btn-primary" href="#">Go somewhere</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-layouts.comp-section>

        <section class="comp-section comp-dropdowns" id="comp_dropdowns">
            <h3 class="section-title">Dropdowns</h3>
            <div>
                <h4 class="card-title">Dropdowns within Text</h4>
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Dropdown </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                    </div>
                </div>
                <hr>
                <h4 class="card-title">Dropdowns within Buttons</h4>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <hr>
                <h4 class="card-title">Split button dropdowns</h4>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary">Action</button>
                    <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary">Action</button>
                    <button type="button" class="btn btn-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-info">Action</button>
                    <button type="button" class="btn btn-info dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-success">Action</button>
                    <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning">Action</button>
                    <button type="button" class="btn btn-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-danger">Action</button>
                    <button type="button" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="comp-section" id="comp_pagination">
            <h3 class="section-title">Pagination</h3>
            <div class="pagination-box">
                <div>
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item active">
                            <a class="page-link" href="#">2 <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul class="pagination">
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                                <span class="visually-hidden">Previous</span>
                            </a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                                <span class="visually-hidden">Next</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul class="pagination pagination-lg">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item active">
                            <a class="page-link" href="#">2 <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul class="pagination pagination-sm">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item active">
                            <a class="page-link" href="#">2 <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="comp-section" id="comp_progress">
            <h3 class="section-title">Progress</h3>
            <div class="progress-example">
                <h5 class="text-muted">Large Progress Bars</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <div class="progress progress-lg">
                                <div class="progress-bar w-10" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-lg">
                                <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-lg">
                                <div class="progress-bar bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-lg">
                                <div class="progress-bar bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-lg">
                                <div class="progress-bar bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="progress progress-lg">
                            <div class="progress-bar progress-bar-striped w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-lg">
                            <div class="progress-bar progress-bar-striped bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-lg">
                            <div class="progress-bar progress-bar-striped bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-lg">
                            <div class="progress-bar progress-bar-striped bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-lg">
                            <div class="progress-bar progress-bar-striped bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                <h5 class="text-muted">Default Progress Bars</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="progress">
                            <div class="progress-bar w-10" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                <h5 class="text-muted">Medium Progress Bars</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <div class="progress progress-md">
                                <div class="progress-bar w-10" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-md">
                                <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-md">
                                <div class="progress-bar bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-md">
                                <div class="progress-bar bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-md">
                                <div class="progress-bar bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="progress progress-md">
                            <div class="progress-bar progress-bar-striped w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-md">
                            <div class="progress-bar progress-bar-striped bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-md">
                            <div class="progress-bar progress-bar-striped bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-md">
                            <div class="progress-bar progress-bar-striped bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-md">
                            <div class="progress-bar progress-bar-striped bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                <h5 class="text-muted">Small Progress Bars</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <div class="progress progress-sm">
                                <div class="progress-bar w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                <h5 class="text-muted">Extra Small Progress Bars</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <div class="progress progress-xs">
                                <div class="progress-bar w-10" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-striped w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-striped bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-striped bg-info w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-striped bg-warning w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-striped bg-danger w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="comp-section" id="comp_tabs">
            <h3 class="section-title">Tabs</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Basic tabs</h4>
                            <ul class="nav nav-tabs">
                                <li class="nav-item"><a class="nav-link active" href="#basictab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#basictab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#basictab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="basictab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="basictab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="basictab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Basic justified tabs</h4>
                            <ul class="nav nav-tabs nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#basic-justified-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#basic-justified-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item dropdown">
                                    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">Dropdown</a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#basic-justified-tab3" data-bs-toggle="tab">Dropdown 1</a>
                                        <a class="dropdown-item" href="#basic-justified-tab4" data-bs-toggle="tab">Dropdown 2</a>
                                    </div>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="basic-justified-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="basic-justified-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="basic-justified-tab3">
                                    Tab content 3
                                </div>
                                <div class="tab-pane" id="basic-justified-tab4">
                                    Tab content 4
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Top line tabs</h4>
                            <ul class="nav nav-tabs nav-tabs-top">
                                <li class="nav-item"><a class="nav-link active" href="#top-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#top-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#top-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="top-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="top-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="top-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Top line justified</h4>
                            <ul class="nav nav-tabs nav-tabs-top nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#top-justified-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#top-justified-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#top-justified-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="top-justified-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="top-justified-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="top-justified-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Bottom line tabs</h6>
                            <ul class="nav nav-tabs nav-tabs-bottom">
                                <li class="nav-item"><a class="nav-link active" href="#bottom-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#bottom-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#bottom-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="bottom-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="bottom-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="bottom-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Bottom line justified</h6>
                            <ul class="nav nav-tabs nav-tabs-bottom nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#bottom-justified-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#bottom-justified-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#bottom-justified-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="bottom-justified-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="bottom-justified-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="bottom-justified-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Solid tabs</h4>
                            <ul class="nav nav-tabs nav-tabs-solid">
                                <li class="nav-item"><a class="nav-link active" href="#solid-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="solid-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="solid-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="solid-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Solid justified</h4>
                            <ul class="nav nav-tabs nav-tabs-solid nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#solid-justified-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-justified-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-justified-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="solid-justified-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="solid-justified-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="solid-justified-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Solid Rounded</h4>
                            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded">
                                <li class="nav-item"><a class="nav-link active" href="#solid-rounded-tab1" data-bs-toggle="tab">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-rounded-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-rounded-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="solid-rounded-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="solid-rounded-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="solid-rounded-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Rounded justified</h4>
                            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#solid-rounded-justified-tab1" data-bs-toggle="tab">Home</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab2" data-bs-toggle="tab">Profile</a></li>
                                <li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab3" data-bs-toggle="tab">Messages</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="solid-rounded-justified-tab1">
                                    Tab content 1
                                </div>
                                <div class="tab-pane" id="solid-rounded-justified-tab2">
                                    Tab content 2
                                </div>
                                <div class="tab-pane" id="solid-rounded-justified-tab3">
                                    Tab content 3
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="comp-section" id="comp_typography">
            <h3 class="section-title">Typography</h3>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Headings</h4>
                            <h1>h1. Bootstrap heading</h1>
                            <h2>h2. Bootstrap heading</h2>
                            <h3>h3. Bootstrap heading</h3>
                            <h4>h4. Bootstrap heading</h4>
                            <h5>h5. Bootstrap heading</h5>
                            <h6>h6. Bootstrap heading</h6>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Blockquotes</h4>
                            <blockquote>
                                <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                    Integer posuere erat a ante.</p>
                            </blockquote>
                            <blockquote class="blockquote">
                                <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                    Integer posuere erat a ante.</p>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Text elements</h4>
                            <p>You can use the mark tag to <mark>highlight</mark> text.</p>
                            <p><del>This line of text is meant to be treated as deleted text.</del></p>
                            <p><s>This line of text is meant to be treated as no longer accurate.</s></p>
                            <p><ins>This line of text is meant to be treated as an addition to the
                                    document.</ins></p>
                            <p><u>This line of text will render as underlined</u></p>
                            <p><small>This line of text is meant to be treated as fine print.</small></p>
                            <p><strong>This line rendered as bold text.</strong></p>
                            <p><em>This line rendered as italicized text.</em></p>
                            <p class="text-monospace">This is in monospace</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Coloured Link</h4>
                            <p class="text-primary">.text-primary</p>
                            <p class="text-secondary">.text-secondary</p>
                            <p class="text-success">.text-success</p>
                            <p class="text-danger">.text-danger</p>
                            <p class="text-warning">.text-warning</p>
                            <p class="text-info">.text-info</p>
                            <p class="text-light bg-dark">.text-light</p>
                            <p class="text-dark">.text-dark</p>
                            <p class="text-muted">.text-muted</p>
                            <p class="text-white bg-dark">.text-white</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Coloured text</h4>
                            <p><a href="#" class="text-primary">Primary link</a></p>
                            <p><a href="#" class="text-secondary">Secondary link</a></p>
                            <p><a href="#" class="text-success">Success link</a></p>
                            <p><a href="#" class="text-danger">Danger link</a></p>
                            <p><a href="#" class="text-warning">Warning link</a></p>
                            <p><a href="#" class="text-info">Info link</a></p>
                            <p><a href="#" class="text-light bg-dark">Light link</a></p>
                            <p><a href="#" class="text-dark">Dark link</a></p>
                            <p><a href="#" class="text-muted">Muted link</a></p>
                            <p><a href="#" class="text-white bg-dark">White link</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Bullet Lists</h4>
                            <ul>
                                <li>Lorem ipsum dolor sit amet</li>
                                <li>Consectetur adipiscing elit</li>
                                <li>Integer molestie lorem at massa</li>
                                <li>Facilisis in pretium nisl aliquet</li>
                                <li>Nulla volutpat aliquam velit
                                    <ul>
                                        <li>Phasellus iaculis neque</li>
                                        <li>Purus sodales ultricies</li>
                                        <li>Vestibulum laoreet porttitor sem</li>
                                        <li>Ac tristique libero volutpat at</li>
                                    </ul>
                                </li>
                                <li>Faucibus porta lacus fringilla vel</li>
                                <li>Aenean sit amet erat nunc</li>
                                <li>Eget porttitor lorem</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Bullet Lists</h4>
                            <ol>
                                <li>Lorem ipsum dolor sit amet</li>
                                <li>Consectetur adipiscing elit</li>
                                <li>Integer molestie lorem at massa</li>
                                <li>Facilisis in pretium nisl aliquet</li>
                                <li>Nulla volutpat aliquam velit
                                    <ul>
                                        <li>Phasellus iaculis neque</li>
                                        <li>Purus sodales ultricies</li>
                                        <li>Vestibulum laoreet porttitor sem</li>
                                        <li>Ac tristique libero volutpat at</li>
                                    </ul>
                                </li>
                                <li>Faucibus porta lacus fringilla vel</li>
                                <li>Aenean sit amet erat nunc</li>
                                <li>Eget porttitor lorem</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h4 class="card-title">Unstyled Lists</h4>
                            <ul class="list-unstyled">
                                <li>Lorem ipsum dolor sit amet</li>
                                <li>Consectetur adipiscing elit</li>
                                <li>Integer molestie lorem at massa</li>
                                <li>Facilisis in pretium nisl aliquet</li>
                                <li>Nulla volutpat aliquam velit
                                    <ul>
                                        <li>Phasellus iaculis neque</li>
                                        <li>Purus sodales ultricies</li>
                                        <li>Vestibulum laoreet porttitor sem</li>
                                        <li>Ac tristique libero volutpat at</li>
                                    </ul>
                                </li>
                                <li>Faucibus porta lacus fringilla vel</li>
                                <li>Aenean sit amet erat nunc</li>
                                <li>Eget porttitor lorem</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <x-layouts.customizer />
    </x-layouts.page-demo>
</x-layouts.app>
