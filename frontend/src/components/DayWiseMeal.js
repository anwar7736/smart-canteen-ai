import React, {Component, Fragment} from 'react';
import {Button, Modal} from "react-bootstrap";
import ResponsiveDataTable from './ResponsiveDataTable';
import Axios from 'axios';
import API from '../api/API';
import cogoToast from '../utils/cogoToast';
import {getCurrentMonthDateRange} from '../utils/dateRange';
import MealOrderInvoice, {formatInvoiceAmount, formatInvoiceDate} from './MealOrderInvoice';

class DayWiseMeal extends React.Component{
        state={
            dataTable : [],
            allDataTable: [],
            user_id   : '',
            member    : null,
            business : null,
            selectedOrder: null,
            invoice   : null,
            ...getCurrentMonthDateRange(),
            filterError: '',
        }

        componentDidMount=()=>{
         const user_id = localStorage.getItem('id');
         const member = {
             name: localStorage.getItem('name') || '',
             phone: localStorage.getItem('phone') || '',
             address: localStorage.getItem('address') || '',
             token_no: localStorage.getItem('token_no') || '',
         };

         window.addEventListener('afterprint', this.handleAfterPrint);
         this.setState({user_id, member}, this.filterByDate);
         Axios.get(API.GetInvoiceBusinessProfile)
             .then(response => this.setState({business: response.data}))
             .catch(error => {
                 console.error('Unable to load invoice business details:', error);
                 cogoToast.error('Business details could not be loaded for the invoice.');
             });
         Axios.get(API.GetUserInvoiceProfile)
             .then(response => this.setState(current => ({
                 member: {
                     ...current.member,
                     name: response.data.name || current.member?.name || '',
                     phone: response.data.phone || current.member?.phone || '',
                     address: response.data.address || current.member?.address || '',
                     token_no: response.data.token_no || current.member?.token_no || '',
                 },
             })))
             .catch(error => console.error('Unable to load member invoice details:', error));
     }

    componentWillUnmount=()=>{
        window.removeEventListener('afterprint', this.handleAfterPrint);
        document.body.classList.remove('printing-day-meal-invoice');
    }

    handleAfterPrint=()=>{
        document.body.classList.remove('printing-day-meal-invoice');
        this.setState({invoice: null});
    }

    printOrder=(order)=>{
        this.setState({invoice: order}, ()=>{
            window.requestAnimationFrame(()=>{
                document.body.classList.add('printing-day-meal-invoice');
                window.print();
            });
        });
    }

    closeOrderDetails=()=>{
        this.setState({selectedOrder: null});
    }

       resetForm=()=>{
            this.setState({...getCurrentMonthDateRange(), filterError: ''}, this.filterByDate);
        }
     
      handleDateChange=(field, value)=>{
           this.setState({[field]: value}, ()=>{
               const {from_date, to_date} = this.state;
               if (!from_date || !to_date) {
                   this.setState({filterError: 'Choose both dates to filter meal records.'});
                   return;
               }
               this.filterByDate();
           });
        }

      filterByDate=()=>{
           const {user_id, from_date, to_date} = this.state;
           if (from_date > to_date) {
               this.setState({filterError: 'The start date must be on or before the end date.'});
               return;
           }
           this.setState({filterError: ''});
                let myData = new FormData();
                myData.append('user_id', user_id);
                myData.append('from_date', from_date);
                myData.append('to_date', to_date);

              Axios.post(API.GetMealFilterByDate, myData)
             .then(response=>{
                 this.setState({dataTable : response.data});
             })
             .catch(error=>{
                cogoToast.error('Something went wrong!');
             })
         } 

 render(){
    const {from_date, to_date, filterError} = this.state;
    const columns = [
            {
                name: 'Meal Take Date',
                selector: 'meal_given_date',
                sortable: true,

            },
            {
                name: 'Token No',
                selector: 'token_no',
                sortable: false,
            },
            {
                name: 'Lunch',
                selector: 'lunch',
                sortable: true,
            },
            {
                name: 'Dinner',
                selector: 'dinner',
                sortable: true,
            }, 
            {
                name: 'Total Meal',
                selector: 'total_meal',
                sortable: true,
            }, 
            {
                name: 'Total Amount',
                selector: 'total_amount',
                sortable: true,
            }, 
            {
                name: 'Delivery Charge',
                selector: 'delivery_charge',
                sortable: true,
            },
            {
                name: 'Delivery Partner',
                selector: row => row.delivery_partner?.name || 'Awaiting assignment',
                sortable: true,
            },
            {
                name: 'Home Delivery',
                selector: 'is_parcel',
                sortable: true,
            }, 
            {
                name: 'Status',
                selector: 'status',
                sortable: true,
            }, 
            {
                name: 'Action',
                selector: row => row.id,
                sortable: false,
                width: '104px',
                minWidth: '104px',
                cell: row => (
                    <div className="table-action-group">
                        <button
                            type="button"
                            onClick={()=>this.setState({selectedOrder: row})}
                            className="table-action-button table-action-success"
                            title="View order details"
                            aria-label="View order details"
                        >
                            <i className="fa fa-book"/>
                        </button>
                        <button
                            type="button"
                            onClick={()=>this.printOrder(row)}
                            className="table-action-button table-action-danger"
                            title="Print order invoice"
                            aria-label="Print order invoice"
                        >
                            <i className="fa fa-print"/>
                        </button>
                    </div>
                )
            },
        ];

 	return(
 		<Fragment>
 			  <div className="container-fluid animated zoomIn transaction-preview">
                    <h3 className="heading-title text-danger text-center m-3">Day Wise Meal Report</h3><hr/>
                    <div className="report-date-filters">
                        <label>From <input value={from_date} onChange={(e)=> this.handleDateChange('from_date', e.target.value)} className="form-control form-control-sm" type="date"/></label>
                        <label>To <input value={to_date} onChange={(e)=> this.handleDateChange('to_date', e.target.value)} className="form-control form-control-sm" type="date"/></label>
                        <button onClick={this.resetForm} className="btn btn-sm btn-outline-secondary">Reset dates</button>
                        {filterError && <p className="field-error w-100" role="alert">{filterError}</p>}
                    </div>
                </div>
                <hr/>
                    <ResponsiveDataTable
                        noHeader={true}
                        paginationPerPage={5}
                        pagination={true}
                        columns={columns}
                        data={this.state.dataTable}
                    />
                    <Modal centered show={Boolean(this.state.selectedOrder)} onHide={this.closeOrderDetails}>
                        <Modal.Header closeButton>
                            <Modal.Title>Order details</Modal.Title>
                        </Modal.Header>
                        <Modal.Body>
                            {this.state.selectedOrder && (
                                <div className="order-details">
                                    <div className="mb-3">
                                        <span className="text-muted">Meal date</span>
                                        <strong className="d-block">{formatInvoiceDate(this.state.selectedOrder.meal_given_date)}</strong>
                                    </div>
                                    <div className="mb-3">
                                        <span className="text-muted">Member token</span>
                                        <strong className="d-block">#{this.state.selectedOrder.token_no || this.state.member?.token_no || '—'}</strong>
                                    </div>
                                    <div className="d-flex justify-content-between mb-2">
                                        <span>Lunch</span>
                                        <strong>{this.state.selectedOrder.lunch || 0} × {formatInvoiceAmount(this.state.selectedOrder.lunch ? Number(this.state.selectedOrder.lunch_amount || 0) / Number(this.state.selectedOrder.lunch) : 0)}</strong>
                                    </div>
                                    <div className="d-flex justify-content-between mb-2">
                                        <span>Dinner</span>
                                        <strong>{this.state.selectedOrder.dinner || 0} × {formatInvoiceAmount(this.state.selectedOrder.dinner ? Number(this.state.selectedOrder.dinner_amount || 0) / Number(this.state.selectedOrder.dinner) : 0)}</strong>
                                    </div>
                                    <hr/>
                                    <div className="d-flex justify-content-between mb-2">
                                        <span>Meal subtotal</span>
                                        <strong>{formatInvoiceAmount(this.state.selectedOrder.total_amount)}</strong>
                                    </div>
                                    <div className="d-flex justify-content-between mb-2">
                                        <span>Delivery fee</span>
                                        <strong>{formatInvoiceAmount(this.state.selectedOrder.delivery_charge)}</strong>
                                    </div>
                                    <div className="d-flex justify-content-between mb-3">
                                        <span>Order total</span>
                                        <strong>{formatInvoiceAmount(Number(this.state.selectedOrder.total_amount || 0) + Number(this.state.selectedOrder.delivery_charge || 0))}</strong>
                                    </div>
                                    <div className="mb-2"><span className="text-muted">Collection: </span>{this.state.selectedOrder.is_parcel === 'Yes' ? 'Home delivery' : 'Canteen pickup'}</div>
                                    <div className="mb-2"><span className="text-muted">Status: </span>{this.state.selectedOrder.status || 'Pending'}</div>
                                    {this.state.selectedOrder.delivery_partner?.name && (
                                        <div className="mb-2"><span className="text-muted">Delivery partner: </span>{this.state.selectedOrder.delivery_partner.name}</div>
                                    )}
                                    {this.state.selectedOrder.notes && (
                                        <div className="mt-3"><span className="text-muted">Note</span><p className="mb-0">{this.state.selectedOrder.notes}</p></div>
                                    )}
                                </div>
                            )}
                        </Modal.Body>
                        <Modal.Footer>
                            <Button variant="danger" onClick={this.closeOrderDetails}>Close</Button>
                        </Modal.Footer>
                    </Modal>
                    <MealOrderInvoice invoice={this.state.invoice} member={this.state.member} business={this.state.business} />
                <br/>
                <br/>
                <br/>

 		</Fragment>
 		)
 }
}
export default DayWiseMeal;