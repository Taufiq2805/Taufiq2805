           <aside class="sidebar navbar-default" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <!-- /input-group -->
                        </li>
                        <li>
                            <a href="index.html" class="active"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                        </li>
                        @if(Auth::user()->is_admin ===1)
                        <li>
                            <a href="{{ route('kategori.index') }}"><i class="fa fa-table fa-fw"></i> Kategori</a>
                        </li>
                        <li>
                            <a href="{{ route('produck.index') }}"><i class="fa fa-table fa-fw"></i> Produk</a>
                        </li>
                        <li>
                            <a href="{{ route('pendaftaran.index') }}"><i class="fa fa-table fa-fw"></i> Pendaftaran</a>
                        </li>
                      @endif
                    </ul>
                </div>
             </aside>