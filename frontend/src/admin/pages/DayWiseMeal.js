import React, {Component, Fragment} from 'react';
import {Button, Card, Col, Container, Modal, Row} from "react-bootstrap";
import ResponsiveDataTable from '../../components/ResponsiveDataTable';
import Axios from 'axios';
import API from './../api/api';
import cogoToast from '../../utils/cogoToast';
import SideBar from '../components/SideBar';
import Select2Field from '../../components/Select2Field';
import {getFieldErrors, getFormError} from '../../utils/formValidation';
import {getCurrentMonthDateRange} from '../../utils/dateRange';
import MealOrderInvoice from '../../components/MealOrderInvoice';

class DayWiseMeal extends React.Component{
        state={
            dataTable : [],
            allDataTable: [],
            user_id   : '',
            name      : '',
            order_id  : '',
            ...getCurrentMonthDateRange(),
            token_no  : '',
            invoice   : null,
            business  : null,
            lunch     : '',
            dinner    : '',
            notes     : '',
            show      : false,
            is_parcel : '',
            meal_status : '',
            currentMealStatus : '',
            mainDiv   : '',
            errors : {},
            formError : '',

        }

        componentDidMount=()=>{
         window.addEventListener('afterprint', this.handleAfterPrint);
         this.filterByDate();
         Axios.get(API.GetInvoiceBusinessProfile)
             .then(response => this.setState({business: response.data}))
             .catch(error => {
                 console.error('Unable to load invoice business details:', error);
                 cogoToast.error('Business details could not be loaded for the invoice.');
             });
     }

    componentWillUnmount=()=>{
        window.removeEventListener('afterprint', this.handleAfterPrint);
        document.body.classList.remove('printing-day-meal-invoice');
        clearTimeout(this.filterTimer);
    }

    handleAfterPrint=()=>{
        document.body.classList.remove('printing-day-meal-invoice');
        this.setState({mainDiv: '', invoice: null});
        this.resetForm();
    }

    changeStatus=()=>{
        const {meal_status, order_id} = this.state;
        if (!meal_status) {
            this.setState({errors: {meal_status: 'Choose a meal status.'}, formError: ''});
            return;
        }
        this.setState({errors: {}, formError: ''});
        Axios.post(API.ChangeMealStatus, {order_id:order_id, meal_status:meal_status})
         .then(response=>{
            if(response.status == 200 && response.data==1)
            {
                this.handleClose();
                this.resetForm();
                this.componentDidMount();
                cogoToast.success('Meal Status Changed Successfully');
            }
            else
            {
                cogoToast.error('Something went wrong!');
            }

         })
         .catch(error=>{
           const fieldErrors = getFieldErrors(error);
           this.setState({
               errors: fieldErrors,
               formError: Object.keys(fieldErrors).length ? '' : getFormError(error),
           });
         })
    }

    handleClose=()=>{
        this.setState({show:false, order_id : '', notes : '', lunch:'', dinner:'', token_no:'', meal_status:'', currentMealStatus:'', errors:{}, formError:''});
     }

    handleOpen=()=>{
        this.setState({show:true, errors: {}, formError: ''});
    }

       resetForm=()=>{
            this.setState({...getCurrentMonthDateRange(), token_no: '', formError: ''}, this.filterByDate);
        }
     
      handleFilterChange=(field, value)=>{
          this.setState({[field]: value, formError: ''}, ()=>{
              const {from_date, to_date, token_no} = this.state;
              if (!from_date && !to_date && !token_no) {
                  this.setState({formError: 'Set a date range or token number to filter meal records.'});
                  return;
              }
              if ((from_date && !to_date) || (!from_date && to_date)) return;
              if (from_date && to_date && from_date > to_date) {
                  this.setState({formError: 'The start date must be on or before the end date.'});
                  return;
              }
              clearTimeout(this.filterTimer);
              this.filterTimer = setTimeout(this.filterByDate, 250);
          });
      }

      filterByDate=()=>{
          const {from_date, to_date, token_no} = this.state;
          if (!token_no && (!from_date || !to_date)) return;
          const myData = new FormData();
          myData.append('token_no', token_no);
          myData.append('from_date', from_date);
          myData.append('to_date', to_date);

          Axios.post(API.GetMealByFilter, myData)
              .then(response=>this.setState({dataTable : response.data}))
              .catch(error=>this.setState({formError: getFormError(error)}));
      }

       printIconOnClick=async(order_id)=>{
          try {
              const response = await Axios.get(API.GetMealByOrderId + order_id);
              const invoice = response.data && response.data[0];
              if (!invoice) {
                  cogoToast.error('Could not find this order to print.');
                  return;
              }

              this.setState({
                  invoice,
                  mainDiv: 'd-none',
              }, ()=>{
                  window.requestAnimationFrame(()=>{
                      document.body.classList.add('printing-day-meal-invoice');
                      window.print();
                  });
              });
          } catch (error) {
              cogoToast.error(getFormError(error) || 'Could not load the order invoice. Please try again.');
          }
       }

       viewIconOnClick=(order_id)=>{
           this.handleOpen();
           this.setState({order_id:order_id});
           Axios.get(API.GetMealByOrderId + order_id)
                     .then(response=>{
                             if(response.data[0].is_parcel==="Yes")
                             {
                                 this.setState({is_parcel : "Home Delivery"});
                             }
                             else
                             {
                                  this.setState({is_parcel : ""});
                             }
                             this.setState({
                                name: response.data[0].name,
                                token_no: response.data[0].token_no,
                                lunch: response.data[0].lunch,
                                dinner: response.data[0].dinner,
                                notes : response.data[0].notes,
                                currentMealStatus : response.data[0].status,
                                meal_status : '',
                            })
                     })
                     .catch(error=>{
                        cogoToast.error('Something went wrong!');
                     })
        }

 render(){
    const {from_date, to_date, show, is_parcel, mainDiv, lunch, meal_status, currentMealStatus, dinner, notes, token_no, name, invoice} = this.state;
    const date = new Date();
    const order_date = date.getDate() + "-" + date.getMonth() + "-" + date.getFullYear();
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
                selector: 'id',
                sortable: false,
                width: '104px',
                minWidth: '104px',
                cell: row => (
                    <div className="table-action-group">
                        <button type="button" onClick={this.viewIconOnClick.bind(this,row.id)} className="table-action-button table-action-success" title="View meal details" aria-label="View meal details">
                            <i className="fa fa-book"/>
                        </button>
                        <button type="button" onClick={this.printIconOnClick.bind(this,row.id)} className="table-action-button table-action-danger" title="Print meal details" aria-label="Print meal details">
                            <i className="fa fa-print"/>
                        </button>
                    </div>
                )
            },
        ];

 	return(
 		<Fragment>
            <SideBar title="Day Wise Meal Details">
 			  <div className={mainDiv + " container-fluid animated zoomIn transaction-preview"}>
                    <h3 className="heading-title text-danger text-center m-3">Day Wise Meal Report</h3><hr/>
                    <div className="report-date-filters">
                       <label>From <input value={from_date} onChange={(e)=>this.handleFilterChange('from_date', e.target.value)} className="form-control form-control-sm" type="date"/></label>
                       <label>To <input value={to_date} onChange={(e)=>this.handleFilterChange('to_date', e.target.value)} className="form-control form-control-sm" type="date"/></label>
                       <label>Token No <input value={token_no} onChange={(e)=>this.handleFilterChange('token_no', e.target.value)} placeholder="Any token" className="form-control form-control-sm" type="text"/></label>
                       <button onClick={this.resetForm} className="btn btn-sm btn-outline-secondary">Reset filters</button>
                       {this.state.formError && <p className="field-error w-100" role="alert">{this.state.formError}</p>}
                    </div>
                    <ResponsiveDataTable
                        noHeader={true}
                        paginationPerPage={5}
                        pagination={true}
                        columns={columns}
                        data={this.state.dataTable}
                    />
                </div>
                <hr/>
                    
                <br/>
                <br/>
                <br/>
        </SideBar>
        <Modal centered scrollable={true} animation={false} className="animated zoomIn" show={show} onHide={this.handleClose}>
                    <Modal.Header>
                        <strong><p className="text-danger">View Order Details</p></strong>
                    </Modal.Header>
                    <Modal.Body>
                        <label className="form-label"><b>Customer Name</b></label>
                        <input value={name} disabled className="form-control form-control-sm" type="text"/> 
                        <label className="form-label "><b>Customer Token No</b></label>
                        <input value={token_no} disabled className="form-control form-control-sm" type="text"/>
                         <label className="form-label"><b>Meal Order Date</b></label>
                        <input value={order_date} disabled className="form-control form-control-sm" type="text"/><br/>
                        <label className="form-label"><b>Ordered Meal Quantity</b></label><br/>
                        <label className="form-label"><b>Lunch</b></label><br/>
                        <input type="text" disabled className="form-control" value={lunch}/><br/>
                        <label className="form-label"><b>Dinner</b></label><br/>
                        <input type="text" disabled className="form-control form-control-sm" value={dinner}/><br/><br/>
                        <label className="form-label"><b>Meal Collecting Way</b></label><br/>
                        <h5 className="text-danger">{is_parcel}</h5>
                        <label className="form-label"><b>Notes</b></label><br/>
                        <textarea value={notes} disabled className="form-control form-control-sm" placeholder="No notes are available..."/>
                        <label className="form-label"><b>Current Meal Status</b></label>
                        <div className="form-control form-control-sm mb-2">{currentMealStatus || 'Loading...'}</div>
                        {currentMealStatus === 'Completed' ? (
                            <p className="text-muted">Completed orders are locked and cannot be changed.</p>
                        ) : (
                            <>
                                <label className="form-label"><b>Next Status</b></label>
                                <Select2Field value={meal_status} onChange={(value)=>this.setState({meal_status:value, errors:{}, formError:''})} ariaLabel="Next meal status">
                                    <option value="">Select next status</option>
                                    {currentMealStatus === 'Pending' && <option value="Processing">Processing</option>}
                                    {currentMealStatus === 'Processing' && <option value="Completed">Completed</option>}
                                </Select2Field><br/>
                            </>
                        )}
                        {this.state.errors.meal_status && <p className="field-error" role="alert">{this.state.errors.meal_status}</p>}
                        {this.state.formError && <p className="field-error" role="alert">{this.state.formError}</p>}
                    </Modal.Body>
                    <Modal.Footer>
                        <Button className="btn-sm btn-danger" onClick={this.handleClose}>
                            Close
                        </Button>
                        {currentMealStatus !== 'Completed' && (
                            <Button className="btn-sm btn-success" onClick={this.changeStatus} disabled={!meal_status}>
                                Update
                            </Button>
                        )}
                    </Modal.Footer>
                </Modal>
                <MealOrderInvoice invoice={invoice} business={this.state.business} />
 		</Fragment>
 		)
 }
}
export default DayWiseMeal;